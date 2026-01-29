<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends ApiController
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            return $this->forbidden('Admin access required');
        }

        $query = User::query();

        // Filter by role
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        // Search
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        // Sort
        $sortField = $request->get('sort', 'name');
        $sortDirection = $request->get('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        // Paginate
        $users = $query->paginate($request->get('per_page', 15));

        // Stats
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'managers' => User::where('role', 'manager')->count(),
            'sales' => User::where('role', 'sales')->count(),
            'viewers' => User::where('role', 'viewer')->count(),
            'active' => User::whereNotNull('email_verified_at')->count(),
            'inactive' => User::whereNull('email_verified_at')->count(),
        ];

        return $this->success([
            'data' => $users,
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ],
            'stats' => $stats
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            return $this->forbidden('Admin access required');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:admin,manager,sales,viewer',
            'phone' => 'nullable|string|max:20',
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'email_verified_at' => $request->has('email_verified') ? now() : null,
        ]);

        return $this->success($newUser, 'User created successfully', 201);
    }

    public function show(User $user)
    {
        $authUser = Auth::user();
        
        if (!$authUser) {
            return $this->unauthorized();
        }
        
        if ($authUser->role !== 'admin' && $authUser->id !== $user->id) {
            return $this->forbidden('You can only view your own profile');
        }

        $stats = [
            'deals_count' => $user->deals()->count(),
            'meetings_count' => $user->meetings()->count(),
            'notes_count' => $user->notes()->count(),
            'last_login' => $user->last_login_at,
        ];

        return $this->success([
            'user' => $user,
            'stats' => $stats,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $authUser = Auth::user();
        
        if (!$authUser) {
            return $this->unauthorized();
        }
        
        if ($authUser->role !== 'admin' && $authUser->id !== $user->id) {
            return $this->forbidden('You can only update your own profile');
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ];

        if ($authUser->role === 'admin') {
            $rules['role'] = 'required|in:admin,manager,sales,viewer';
        }

        $validated = $request->validate($rules);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? $user->phone;

        if ($authUser->role === 'admin') {
            $user->role = $validated['role'];
            
            if ($request->has('email_verified')) {
                $user->email_verified_at = now();
            } else {
                $user->email_verified_at = null;
            }
        }

        if ($request->filled('password')) {
            $request->validate([
                'password' => ['confirmed', Rules\Password::defaults()],
            ]);
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return $this->success($user, 'User updated successfully');
    }

    public function destroy(User $user)
    {
        $authUser = Auth::user();
        if (!$authUser || $authUser->role !== 'admin') {
            return $this->forbidden('Admin access required');
        }

        if ($authUser->id === $user->id) {
            return $this->error('You cannot delete your own account', 422);
        }

        $user->delete();

        return $this->success(null, 'User deleted successfully');
    }

    public function bulkActions(Request $request)
    {
        $authUser = Auth::user();
        if (!$authUser || $authUser->role !== 'admin') {
            return $this->forbidden('Admin access required');
        }

        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'users' => 'required|array',
            'users.*' => 'exists:users,id',
        ]);

        $users = User::whereIn('id', $request->users)->get();

        $processed = 0;
        foreach ($users as $user) {
            if ($request->action === 'delete' && $user->id === $authUser->id) {
                continue;
            }

            switch ($request->action) {
                case 'activate':
                    $user->email_verified_at = now();
                    $user->save();
                    $processed++;
                    break;
                case 'deactivate':
                    $user->email_verified_at = null;
                    $user->save();
                    $processed++;
                    break;
                case 'delete':
                    $user->delete();
                    $processed++;
                    break;
            }
        }

        return $this->success([
            'processed' => $processed
        ], 'Bulk action completed successfully');
    }
}