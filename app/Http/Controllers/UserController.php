<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('outlet')->get();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('admin.user.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'role' => 'required',
            'outlet_id' => 'nullable|exists:outlets,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'outlet_id' => $request->outlet_id,
        ]);

        // Log activity
        ActivityLog::log('create', $user, "Created new user: {$user->name} with role: {$user->role}");

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        $outlets = Outlet::all();
        return view('admin.user.edit', compact('user', 'outlets'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $user->id,
            'role' => 'required',
            'outlet_id' => 'nullable|exists:outlets,id',
        ]);

        $oldData = $user->toArray();
        
        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
            'outlet_id' => $request->outlet_id,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Log activity
        ActivityLog::log('update', $user, "Updated user: {$user->name}", $oldData, $user->toArray());

        return redirect()->route('user.index')->with('success', 'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $userName = $user->name;
        $userRole = $user->role;
        
        // Log activity before deletion
        ActivityLog::log('delete', $user, "Deleted user: {$userName} with role: {$userRole}");
        
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }
}
