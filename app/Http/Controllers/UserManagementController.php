<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserManagementController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display list of users (Master only)
     */
    public function index()
    {
        $this->authorize('viewAny', User::class);

        $users = User::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show form to create new user
     */
    public function create()
    {
        $this->authorize('create', User::class);
        
        $roles = [
            'user' => 'User (Regular)',
            'doa' => 'DOA User',
            'umum' => 'UMUM Manager',
            'sk' => 'SK Manager',
            'qms' => 'QMS Manager',
            'acs' => 'ACS Manager',
            'master' => 'Master Admin',
        ];

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store new user
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,doa,umum,sk,qms,acs,master',
            'department' => 'required|in:GR400,GR3000,IT',
            'is_doa_admin' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_doa_admin'] = $request->boolean('is_doa_admin') && $validated['role'] === 'doa';

        User::create($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Show form to edit user
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        $roles = [
            'user' => 'User (Regular)',
            'doa' => 'DOA User',
            'umum' => 'UMUM Manager',
            'sk' => 'SK Manager',
            'qms' => 'QMS Manager',
            'acs' => 'ACS Manager',
            'master' => 'Master Admin',
        ];

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:user,doa,umum,sk,qms,acs,master',
            'department' => 'required|in:GR400,GR3000,IT',
            'is_doa_admin' => 'boolean',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_doa_admin'] = $request->boolean('is_doa_admin') && $validated['role'] === 'doa';

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
