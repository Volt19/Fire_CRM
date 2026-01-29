<?php

namespace App\Http\Controllers\Api;

use App\Models\Meeting;
use App\Models\Company;
use App\Models\Contact;
use App\Http\Resources\MeetingResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingController extends ApiController
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Meeting::class);

        $query = Meeting::with(['company', 'contact', 'creator']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by company
        if ($request->has('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Filter by contact
        if ($request->has('contact_id')) {
            $query->where('contact_id', $request->contact_id);
        }

        // Show upcoming by default if no status filter
        if (!$request->has('status')) {
            $query->where('scheduled_on', '>=', now())
                  ->where('status', 'scheduled');
        }

        // Search
        if ($request->has('search')) {
            $query->where('notes', 'like', "%{$request->search}%");
        }

        // Sort
        $sortField = $request->get('sort', 'scheduled_on');
        $sortDirection = $request->get('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        // Paginate
        $meetings = $query->paginate($request->get('per_page', 10));

        // Stats
        $stats = [
            'total' => Meeting::count(),
            'scheduled' => Meeting::where('status', 'scheduled')->count(),
            'done' => Meeting::where('status', 'done')->count(),
            'cancelled' => Meeting::where('status', 'cancelled')->count(),
            'upcoming' => Meeting::where('status', 'scheduled')
                ->where('scheduled_on', '>=', now())
                ->count(),
        ];

        return $this->success([
            'data' => MeetingResource::collection($meetings),
            'meta' => [
                'current_page' => $meetings->currentPage(),
                'last_page' => $meetings->lastPage(),
                'per_page' => $meetings->perPage(),
                'total' => $meetings->total(),
            ],
            'stats' => $stats
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Meeting::class);

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'contact_id' => 'nullable|exists:contacts,id',
            'scheduled_on' => 'required|date',
            'reminder_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,done,cancelled',
        ]);

        $meeting = Meeting::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        $meeting->load(['company', 'contact', 'creator']);

        return $this->success(
            new MeetingResource($meeting),
            'Meeting scheduled successfully',
            201
        );
    }

    public function show(Meeting $meeting)
    {
        $this->authorize('view', $meeting);

        $meeting->load(['company', 'contact', 'creator', 'notes']);

        return $this->success(new MeetingResource($meeting));
    }

    public function update(Request $request, Meeting $meeting)
    {
        $this->authorize('update', $meeting);

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'contact_id' => 'nullable|exists:contacts,id',
            'scheduled_on' => 'required|date',
            'reminder_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,done,cancelled',
        ]);

        $meeting->update($validated);
        $meeting->load(['company', 'contact', 'creator']);

        return $this->success(
            new MeetingResource($meeting),
            'Meeting updated successfully'
        );
    }

    public function destroy(Meeting $meeting)
    {
        $this->authorize('delete', $meeting);

        $meeting->delete();

        return $this->success(null, 'Meeting deleted successfully');
    }

    public function updateStatus(Request $request, Meeting $meeting)
    {
        $this->authorize('update', $meeting);

        $request->validate([
            'status' => 'required|in:scheduled,done,cancelled',
        ]);

        $meeting->update(['status' => $request->status]);

        return $this->success(
            new MeetingResource($meeting),
            'Meeting status updated successfully'
        );
    }

    public function calendar(Request $request)
    {
        $this->authorize('viewAny', Meeting::class);

        $request->validate([
            'start' => 'required|date',
            'end' => 'required|date',
        ]);

        $meetings = Meeting::with(['company', 'contact'])
            ->whereBetween('scheduled_on', [$request->start, $request->end])
            ->where('status', 'scheduled')
            ->get()
            ->map(function ($meeting) {
                return [
                    'id' => $meeting->id,
                    'title' => $meeting->company?->name . ' Meeting',
                    'start' => $meeting->scheduled_on->toIso8601String(),
                    'end' => $meeting->scheduled_on->addHour()->toIso8601String(),
                    'company' => $meeting->company?->name,
                    'contact' => $meeting->contact?->name,
                    'status' => $meeting->status,
                ];
            });

        return $this->success($meetings);
    }
}