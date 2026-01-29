<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Add this import

class MeetingController extends Controller
{
    public function index(Request $request)
    {
        $query = Meeting::with(['company', 'contact', 'creator']);
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Show upcoming meetings by default
        if (!$request->has('status')) {
            $query->where('scheduled_on', '>=', now())
                  ->orWhere('status', 'scheduled');
        }

        $meetings = $query->latest()->paginate(10);

        return view('meetings.index', compact('meetings'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $contacts = Contact::orderBy('name')->get();
        
        return view('meetings.create', compact('companies', 'contacts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'contact_id' => 'nullable|exists:contacts,id',
            'scheduled_on' => 'required|date',
            'reminder_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,done,cancelled',
        ]);

        Meeting::create([
            'company_id' => $request->company_id,
            'contact_id' => $request->contact_id,
            'created_by' => Auth::id(), // Use Auth facade
            'scheduled_on' => $request->scheduled_on,
            'reminder_at' => $request->reminder_at,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);

        return redirect()->route('meetings.index')
            ->with('success', 'Meeting scheduled successfully!');
    }

    public function show(Meeting $meeting)
    {
        $meeting->load(['company', 'contact', 'creator']);
        
        // Load related notes - adjust based on your relationship
        $notes = $meeting->notes()->paginate(10);

        return view('meetings.show', compact('meeting', 'notes'));
    }

    public function edit(Meeting $meeting)
    {
        $this->authorize('update', $meeting);
        $companies = Company::orderBy('name')->get();
        $contacts = Contact::orderBy('name')->get();
        
        return view('meetings.edit', compact('meeting', 'companies', 'contacts'));
    }

    public function update(Request $request, Meeting $meeting)
    {
        $this->authorize('update', $meeting);
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'contact_id' => 'nullable|exists:contacts,id',
            'scheduled_on' => 'required|date',
            'reminder_at' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,done,cancelled',
        ]);

        $meeting->update($request->all());

        return redirect()->route('meetings.show', $meeting->id)
            ->with('success', 'Meeting updated successfully.');
    }

    public function destroy(Meeting $meeting)
    {
        $this->authorize('delete', $meeting);
        $meeting->delete();
        return redirect()->route('meetings.index')
            ->with('success', 'Meeting deleted successfully.');
    }

    /**
     * Get meetings for a specific company
     */
    public function forCompany(Company $company)
    {
        $meetings = $company->meetings()
            ->with('contact')
            ->latest()
            ->paginate(10);

        return view('meetings.index', compact('meetings'));
    }

    /**
     * Update meeting status only
     */
    public function updateStatus(Request $request, Meeting $meeting)
    {
        $this->authorize('update', $meeting);
        $request->validate([
            'status' => 'required|in:scheduled,done,cancelled',
        ]);

        $meeting->update(['status' => $request->status]);

        return redirect()->back()
            ->with('success', 'Meeting status updated successfully.');
    }
}