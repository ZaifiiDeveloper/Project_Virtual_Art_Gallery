<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 🟩 Show all users
    public function index()
    {
        $users = User::where('role', 'user')->get(); // Only regular users
        return view('admin.users.index', compact('users'));
    }

    // 🟩 Show form to create new user
    public function create()
    {
        return view('admin.users.create');
    }

    // 🟩 Store new user
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user'  // default role
        ]);

        // ✅ LOGGING: Store recent activity
        Activity::create([
            'type' => 'user',
            'description' => 'New user created: ' . $user->name,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    // 🟩 Show edit form
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // 🟩 Update user
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // ✅ Activity Log
        Activity::create([
            'type' => 'user',
            'description' => 'User updated: ' . $user->name,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully!');
    }

    // 🟩 Delete user
    public function destroy(User $user)
    {
        // ✅ Activity Log BEFORE delete (because we need the name)
        Activity::create([
            'type' => 'user',
            'description' => 'User deleted: ' . $user->name,
        ]);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
    }
}
