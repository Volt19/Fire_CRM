<?php

namespace App\Http\Controllers\Api;

use App\Models\Company;
use App\Models\Deal;
use App\Models\Meeting;
use App\Models\Contact;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends ApiController
{
    public function index()
    {
        $user = Auth::user();

        // Basic stats
        $stats = [
            'companies' => Company::count(),
            'contacts' => Contact::count(),
            'deals' => Deal::count(),
            'open_deals' => Deal::whereIn('status', ['lead', 'qualified', 'proposal'])->count(),
            'won_deals' => Deal::where('status', 'won')->count(),
            'meetings' => Meeting::where('status', 'scheduled')->count(),
            'notes' => Note::count(),
            'total_deal_value' => Deal::sum('value'),
            'won_deal_value' => Deal::where('status', 'won')->sum('value'),
        ];

        // User-specific stats
        $userStats = [
            'my_deals' => Deal::where('created_by', $user->id)->count(),
            'my_open_deals' => Deal::where('created_by', $user->id)
                ->whereIn('status', ['lead', 'qualified', 'proposal'])
                ->count(),
            'my_meetings' => Meeting::where('created_by', $user->id)
                ->where('status', 'scheduled')
                ->count(),
            'my_notes' => Note::where('author_id', $user->id)->count(),
        ];

        // Recent activities
        $recentDeals = Deal::with('company')
            ->latest()
            ->take(5)
            ->get();

        $upcomingMeetings = Meeting::with(['company', 'contact'])
            ->where('status', 'scheduled')
            ->where('scheduled_on', '>=', now())
            ->orderBy('scheduled_on')
            ->take(5)
            ->get();

        // Deal pipeline
        $pipeline = [
            'lead' => Deal::where('status', 'lead')->sum('value'),
            'qualified' => Deal::where('status', 'qualified')->sum('value'),
            'proposal' => Deal::where('status', 'proposal')->sum('value'),
            'won' => Deal::where('status', 'won')->sum('value'),
            'lost' => Deal::where('status', 'lost')->sum('value'),
        ];

        return $this->success([
            'stats' => $stats,
            'user_stats' => $userStats,
            'recent_deals' => $recentDeals,
            'upcoming_meetings' => $upcomingMeetings,
            'pipeline' => $pipeline,
        ]);
    }

    public function stats()
    {
        // Monthly deal statistics
        $monthlyDeals = Deal::selectRaw('
                YEAR(created_at) as year,
                MONTH(created_at) as month,
                COUNT(*) as count,
                SUM(value) as value,
                SUM(CASE WHEN status = "won" THEN value ELSE 0 END) as won_value
            ')
            ->whereYear('created_at', date('Y'))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Deal conversion rate
        $totalDeals = Deal::count();
        $wonDeals = Deal::where('status', 'won')->count();
        $conversionRate = $totalDeals > 0 ? ($wonDeals / $totalDeals) * 100 : 0;

        // Top companies by deal value
        $topCompanies = Company::withSum('deals', 'value')
            ->orderBy('deals_sum_value', 'desc')
            ->take(10)
            ->get();

        return $this->success([
            'monthly_deals' => $monthlyDeals,
            'conversion_rate' => round($conversionRate, 2),
            'top_companies' => $topCompanies,
        ]);
    }
}