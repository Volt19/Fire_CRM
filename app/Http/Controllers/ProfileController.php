<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Meeting;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Get user statistics
        $stats = [
            'dealsCount' => Deal::where('created_by', $user->id)->count(),
            'meetingsCount' => Meeting::where('created_by', $user->id)->count(),
            'notesCount' => Note::where('author_id', $user->id)->count(),
            'companiesCount' => Company::count(), 
            'contactsCount' => Contact::count(),
        ];
        
        // Get recent activity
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
        
        return view('profile.index', [
            'user' => $user,
            'stats' => $stats,
            'recentDeals' => $recentDeals,
            'recentMeetings' => $recentMeetings,
            'recentNotes' => $recentNotes,
        ]);
    }
    
    public function settings()
    {
        return view('profile.settings', ['user' => Auth::user()]);
    }
    
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);
        
        $user->update($request->only(['name', 'email']));
        
        return redirect()->route('profile.index')
            ->with('success', 'Profile updated successfully.');
    }
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        
        /** @var User $user */
        $user = Auth::user();
        
        
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        
        return redirect()->route('profile.index')
            ->with('success', 'Password updated successfully.');
    }

}
    
   
