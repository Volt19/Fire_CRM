<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Deal;
use App\Models\Meeting;
use App\Models\Contact;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get statistics
        $stats = [
            'companiesCount' => Company::count(),
            'dealsCount' => Deal::count(),
            'openDeals' => Deal::whereIn('status', ['lead', 'qualified', 'proposal'])->count(),
            'meetingsCount' => Meeting::where('status', 'scheduled')->count(),
            'contactsCount' => Contact::count(),
            'notesCount' => Note::count(),
        ];
        
        // Get total deal value
        $totalValue = Deal::sum('value');
        
        // Get today's meetings
        $todayMeetings = Meeting::whereDate('scheduled_on', now()->toDateString())
            ->where('status', 'scheduled')
            ->count();
        
        // Get recent deals
        $recentDeals = Deal::with('company')
            ->latest()
            ->take(5)
            ->get();
        
        // Get upcoming meetings
        $upcomingMeetings = Meeting::with(['company', 'contact'])
            ->where('status', 'scheduled')
            ->where('scheduled_on', '>=', now())
            ->orderBy('scheduled_on')
            ->take(5)
            ->get();
        
        // Get recent activity
        $recentActivity = $this->getRecentActivity();
        
        return view('dashboard', compact(
            'stats',
            'totalValue',
            'todayMeetings',
            'recentDeals',
            'upcomingMeetings',
            'recentActivity'
        ));
    }
    
    private function getRecentActivity()
    {
        $user = Auth::user();
        $activities = collect();
        
        // Recent deals created by user
        $recentDeals = Deal::where('created_by', $user->id)
            ->with('company')
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($deal) {
                return (object) [
                    'type' => 'deal',
                    'title' => 'New Deal Created: ' . $deal->title,
                    'description' => 'Company: ' . ($deal->company->name ?? 'N/A') . ' • Value: $' . number_format($deal->value, 2),
                    'created_at' => $deal->created_at,
                ];
            });
        
        // Recent meetings
        $recentMeetings = Meeting::where('created_by', $user->id)
            ->with(['company', 'contact'])
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($meeting) {
                return (object) [
                    'type' => 'meeting',
                    'title' => 'Meeting Scheduled',
                    'description' => 'With ' . ($meeting->company->name ?? 'N/A') . ' at ' . $meeting->scheduled_on->format('g:i A'),
                    'created_at' => $meeting->created_at,
                ];
            });
        
        // Recent notes
        $recentNotes = Note::where('author_id', $user->id)
            ->with('company')
            ->latest()
            ->take(2)
            ->get()
            ->map(function ($note) {
                return (object) [
                    'type' => 'note',
                    'title' => 'Note Added',
                    'description' => Str::limit($note->content, 50),
                    'created_at' => $note->created_at,
                ];
            });
        
        // Combine all activities
        $activities = $recentDeals->merge($recentMeetings)->merge($recentNotes);
        
        // Sort by date and limit to 8 items
        return $activities->sortByDesc('created_at')->take(8);
    }
}