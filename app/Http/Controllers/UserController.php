<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Helper method to check if user is admin
    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized. Admin access required.');
        }
    }

    public function index()
    {
        $this->checkAdmin();
        
        $users = User::latest()->paginate(10);
        
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'managers' => User::where('role', 'manager')->count(),
            'sales' => User::where('role', 'sales')->count(),
            'viewers' => User::where('role', 'viewer')->count(),
            'active' => User::where('email_verified_at', '!=', null)->count(),
            'inactive' => User::whereNull('email_verified_at')->count(),
        ];

        return view('users.index', compact('users', 'stats'));
    }

    public function create()
    {
        $this->checkAdmin();
        return view('users.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin,manager,sales,viewer',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'email_verified_at' => $request->has('email_verified') ? now() : null,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $authUser = Auth::user();
        
        // Allow users to view their own profile, but restrict others
        if ($authUser->id !== $user->id && $authUser->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $userStats = [
            'deals_count' => $user->deals()->count(),
            'meetings_count' => $user->meetings()->count(),
            'notes_count' => $user->notes()->count(),
            'last_login' => $user->last_login_at ?? 'Never',
        ];

        return view('users.show', compact('user', 'userStats'));
    }

    public function edit(User $user)
    {
        $authUser = Auth::user();
        
        // Prevent non-admins from editing other users
        if ($authUser->id !== $user->id && $authUser->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $authUser = Auth::user();
        
        // Prevent non-admins from updating other users
        if ($authUser->id !== $user->id && $authUser->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ];

        // Only admins can change roles
        if ($authUser->role === 'admin') {
            $rules['role'] = 'required|in:admin,manager,sales,viewer';
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        // Only admins can change roles
        if ($authUser->role === 'admin') {
            $data['role'] = $request->role;
            
            if ($request->has('email_verified')) {
                $data['email_verified_at'] = now();
            } else {
                $data['email_verified_at'] = null;
            }
        }

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        $redirectRoute = $authUser->role === 'admin' ? 'users.index' : 'profile.index';
        
        return redirect()->route($redirectRoute)
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->checkAdmin();
        
        $authUser = Auth::user();
        
        if ($authUser->id === $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function bulkActions(Request $request)
    {
        $this->checkAdmin();
        
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'users' => 'required|array',
            'users.*' => 'exists:users,id',
        ]);

        $authUser = Auth::user();
        $users = User::whereIn('id', $request->users)->get();

        foreach ($users as $user) {
            if ($request->action === 'delete' && $user->id === $authUser->id) {
                continue;
            }

            switch ($request->action) {
                case 'activate':
                    $user->update(['email_verified_at' => now()]);
                    break;
                case 'deactivate':
                    $user->update(['email_verified_at' => null]);
                    break;
                case 'delete':
                    $user->delete();
                    break;
            }
        }

        return redirect()->route('users.index')
            ->with('success', 'Bulk action completed successfully.');
    }

    public function impersonate(User $user)
    {
        $this->checkAdmin();
        
        session(['original_user_id' => Auth::id()]);
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Now impersonating ' . $user->name);
    }

    public function stopImpersonate()
    {
        if (!session()->has('original_user_id')) {
            return redirect()->route('dashboard');
        }

        $originalUserId = session('original_user_id');
        session()->forget('original_user_id');

        $originalUser = User::find($originalUserId);
        
        if ($originalUser) {
            Auth::login($originalUser);
        }

        return redirect()->route('users.index')
            ->with('success', 'Stopped impersonating.');
    }
}