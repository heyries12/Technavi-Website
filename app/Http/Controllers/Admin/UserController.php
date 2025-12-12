<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * User Management Controller
 * 
 * Handles all CRUD operations for user management in the admin panel.
 */
class UserController extends Controller
{
    /**
     * Display a listing of users with search and filter options.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            $query = User::query();
            
            // Search by name or email
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            // Filter by role
            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }
            
            // Filter by status
            if ($request->filled('status')) {
                $query->where('is_active', $request->status === 'active');
            }
            
            // Apply sorting
            $sortField = $request->get('sort', 'created_at');
            $sortDirection = $request->get('direction', 'desc');
            $query->orderBy($sortField, $sortDirection);
            
            $users = $query->paginate(15)->withQueryString();
            
            return view('admin.users.index', compact('users'));
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to load users. Please try again.');
        }
    }

    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'role' => ['required', 'in:user,admin'],
                'phone' => ['nullable', 'string', 'max:20'],
                'bio' => ['nullable', 'string'],
                'avatar' => ['nullable', 'image', 'max:2048'],
            ]);
            
            // Convert role to is_admin boolean
            $validated['is_admin'] = ($validated['role'] === 'admin');
            unset($validated['role']);
            
            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                $validated['profile_picture'] = $request->file('avatar')
                    ->store('profile_pictures', 'public');
            }
            
            // Hash password
            $validated['password'] = Hash::make($validated['password']);
            
            User::create($validated);
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User created successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create user. Please try again.');
        }
    }

    /**
     * Display the specified user with their tutorials.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        try {
            $user = User::with('tutorials')->findOrFail($id);
            
            return view('admin.users.show', compact('user'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'User not found.');
        }
    }

    /**
     * Show the form for editing the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        try {
            $user = User::findOrFail($id);
            
            return view('admin.users.edit', compact('user'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'User not found.');
        }
    }

    /**
     * Update the specified user in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
                'password' => ['nullable', 'string', 'min:8', 'confirmed'],
                'role' => ['required', 'in:user,admin'],
                'phone' => ['nullable', 'string', 'max:20'],
                'bio' => ['nullable', 'string'],
                'avatar' => ['nullable', 'image', 'max:2048'],
            ]);
            
            // Convert role to is_admin boolean
            $validated['is_admin'] = ($validated['role'] === 'admin');
            unset($validated['role']);
            
            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->profile_picture) {
                    \Storage::disk('public')->delete($user->profile_picture);
                }
                
                $validated['profile_picture'] = $request->file('avatar')
                    ->store('profile_pictures', 'public');
            }
            
            // Only update password if provided
            if ($request->filled('password')) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }
            
            $user->update($validated);
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User updated successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update user. Please try again.');
        }
    }

    /**
     * Soft delete the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Prevent self-deletion
            if ($user->id === auth()->id()) {
                return back()->with('error', 'You cannot delete your own account.');
            }
            
            $user->delete();
            
            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete user. Please try again.');
        }
    }

    /**
     * Toggle user active status.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Prevent self-deactivation
            if ($user->id === auth()->id()) {
                return back()->with('error', 'You cannot deactivate your own account.');
            }
            
            $user->update(['is_active' => !$user->is_active]);
            
            $status = $user->is_active ? 'activated' : 'deactivated';
            
            return back()->with('success', "User {$status} successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to toggle user status. Please try again.');
        }
    }
}