<?php

namespace App\Http\Controllers\Api;

use App\Models\Note;
use App\Models\Company;
use App\Models\Meeting;
use App\Http\Resources\NoteResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends ApiController
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Note::class);

        $query = Note::with(['company', 'author', 'meetings']);

        // Filter by company
        if ($request->has('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Filter by author
        if ($request->has('author_id')) {
            $query->where('author_id', $request->author_id);
        }

        // Filter by template
        if ($request->has('template')) {
            $query->where('template_name', $request->template);
        }

        // Search
        if ($request->has('search')) {
            $query->where('content', 'like', "%{$request->search}%");
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        // Paginate
        $notes = $query->paginate($request->get('per_page', 15));

        // Templates list
        $templates = Note::distinct()->pluck('template_name')->filter();

        return $this->success([
            'data' => NoteResource::collection($notes),
            'meta' => [
                'current_page' => $notes->currentPage(),
                'last_page' => $notes->lastPage(),
                'per_page' => $notes->perPage(),
                'total' => $notes->total(),
            ],
            'templates' => $templates
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Note::class);

        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'template_name' => 'nullable|string|max:100',
            'content' => 'required|string|min:10',
            'meeting_ids' => 'nullable|array',
            'meeting_ids.*' => 'exists:meetings,id',
        ]);

        $note = Note::create([
            'company_id' => $request->company_id,
            'author_id' => Auth::id(),
            'template_name' => $request->template_name,
            'content' => $request->content,
        ]);

        // Attach to meetings
        if ($request->has('meeting_ids')) {
            $note->meetings()->attach($request->meeting_ids);
        }

        $note->load(['company', 'author', 'meetings']);

        return $this->success(
            new NoteResource($note),
            'Note created successfully',
            201
        );
    }

    public function show(Note $note)
    {
        $this->authorize('view', $note);

        $note->load(['company', 'author', 'meetings']);

        return $this->success(new NoteResource($note));
    }

    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);

        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'template_name' => 'nullable|string|max:100',
            'content' => 'required|string|min:10',
            'meeting_ids' => 'nullable|array',
            'meeting_ids.*' => 'exists:meetings,id',
        ]);

        $note->update([
            'company_id' => $request->company_id,
            'template_name' => $request->template_name,
            'content' => $request->content,
        ]);

        // Sync meetings
        if ($request->has('meeting_ids')) {
            $note->meetings()->sync($request->meeting_ids);
        } else {
            $note->meetings()->detach();
        }

        $note->load(['company', 'author', 'meetings']);

        return $this->success(
            new NoteResource($note),
            'Note updated successfully'
        );
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $note->delete();

        return $this->success(null, 'Note deleted successfully');
    }

    public function byTemplate($template)
    {
        $this->authorize('viewAny', Note::class);

        $notes = Note::with(['company', 'author'])
            ->where('template_name', $template)
            ->latest()
            ->paginate(10);

        return $this->success([
            'data' => NoteResource::collection($notes),
            'meta' => [
                'current_page' => $notes->currentPage(),
                'last_page' => $notes->lastPage(),
                'per_page' => $notes->perPage(),
                'total' => $notes->total(),
            ],
            'template' => $template
        ]);
    }

    public function templates()
    {
        $this->authorize('viewAny', Note::class);

        $templates = Note::select('template_name')
            ->distinct()
            ->whereNotNull('template_name')
            ->pluck('template_name');

        $templateNotes = [];
        foreach ($templates as $template) {
            $templateNotes[$template] = Note::with(['company', 'author'])
                ->where('template_name', $template)
                ->latest()
                ->take(5)
                ->get();
        }

        return $this->success([
            'templates' => $templates,
            'notes_by_template' => $templateNotes
        ]);
    }
}