<?php

namespace App\Http\Controllers\Api;

use App\Models\Deal;
use App\Models\Meeting;
use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends ApiController
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        // User statistics
        $stats = [
            'deals' => Deal::where('created_by', $user->id)->count(),
            'meetings' => Meeting::where('created_by', $user->id)->count(),
            'notes' => Note::where('author_id', $user->id)->count(),
            'won_deals' => Deal::where('created_by', $user->id)
                ->where('status', 'won')
                ->count(),
            'deal_value' => Deal::where('created_by', $user->id)->sum('value'),
            'won_value' => Deal::where('created_by', $user->id)
                ->where('status', 'won')
                ->sum('value'),
        ];

        // Recent activities
        $recentDeals = Deal::where('created_by', $user->id)
            ->with('company')
            ->latest()
            ->take(5)
            ->get();

        $recentMeetings = Meeting::where('created_by', $user->id)
            ->with(['company', 'contact'])
            ->latest()
            ->take(5)
            ->get();

        $recentNotes = Note::where('author_id', $user->id)
            ->with('company')
            ->latest()
            ->take(5)
            ->get();

        return $this->success([
            'user' => $user,
            'stats' => $stats,
            'recent_deals' => $recentDeals,
            'recent_meetings' => $recentMeetings,
            'recent_notes' => $recentNotes,
        ]);
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? $user->phone;
        $user->save(); // Now Intelephense recognizes this

        return $this->success($user, 'Profile updated successfully');
    }

    public function updatePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return $this->error('Current password is incorrect', 422);
        }

        $user->password = Hash::make($request->password);
        $user->save(); // Now Intelephense recognizes this

        return $this->success(null, 'Password updated successfully');
    }
}