<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Company;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $query = Note::with(['company', 'author']);
        
        // Filter by company
        if ($request->has('company_id') && $request->company_id) {
            $query->where('company_id', $request->company_id);
        }
        
        // Filter by template
        if ($request->has('template') && $request->template) {
            $query->where('template_name', $request->template);
        }
        
        // Filter by author
        if ($request->has('author_id') && $request->author_id) {
            $query->where('author_id', $request->author_id);
        }
        
        // Search
        if ($request->has('search') && $request->search) {
            $query->where('content', 'like', '%' . $request->search . '%');
        }

        $notes = $query->latest()->paginate(15);
        
        $companies = Company::orderBy('name')->get();
        $templates = Note::distinct()->pluck('template_name')->filter();

        return view('notes.index', compact('notes', 'companies', 'templates'));
    }

    public function create(Request $request)
    {
        $companies = Company::orderBy('name')->get();
        $meetings = Meeting::orderBy('scheduled_on', 'desc')->get();
        
        $prefilled = [
            'company_id' => $request->company_id,
            'meeting_id' => $request->meeting_id,
        ];

        return view('notes.create', compact('companies', 'meetings', 'prefilled'));
    }

    public function store(Request $request)
    {
        $request->validate([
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

        // Attach to meetings if provided
        if ($request->has('meeting_ids') && is_array($request->meeting_ids)) {
            $note->meetings()->attach($request->meeting_ids);
        }

        return redirect()->route('notes.show', $note->id)
            ->with('success', 'Note created successfully!');
    }

    public function show(Note $note)
    {
        $note->load(['company', 'author', 'meetings']);
        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        $this->authorize('update', $note);
        $companies = Company::orderBy('name')->get();
        $meetings = Meeting::orderBy('scheduled_on', 'desc')->get();
        $note->load('meetings');
        
        return view('notes.edit', compact('note', 'companies', 'meetings'));
    }

    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);
        $request->validate([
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

        return redirect()->route('notes.show', $note->id)
            ->with('success', 'Note updated successfully!');
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);
        $note->delete();
        return redirect()->route('notes.index')
            ->with('success', 'Note deleted successfully!');
    }

    public function templates()
    {
        $templates = Note::select('template_name')
            ->distinct()
            ->whereNotNull('template_name')
            ->pluck('template_name');
            
        $templateNotes = [];
        foreach ($templates as $template) {
            $templateNotes[$template] = Note::with(['company', 'author'])
                ->where('template_name', $template)
                ->latest()
                ->paginate(10);
        }

        return view('notes.templates', compact('templateNotes', 'templates'));
    }

    public function forCompany(Company $company)
    {
        $notes = $company->notes()
            ->with('author')
            ->latest()
            ->paginate(15);

        return view('notes.index', compact('notes', 'company'));
    }
}