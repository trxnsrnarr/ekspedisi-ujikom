<?php
// app/Http/Controllers/Admin/UserController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('branch')->orderBy('created_at', 'desc')->paginate(15);
        $roles = ['admin', 'cashier', 'courier', 'manager'];
        
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->get();
        $roles = ['admin', 'cashier', 'courier', 'manager'];
        
        return view('admin.users.create', compact('branches', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,cashier,courier,manager',
            'branch_id' => 'nullable|exists:branches,id',
            'phone' => 'nullable|string|max:15',
        ]);
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'branch_id' => $request->branch_id,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);
        
        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $branches = Branch::where('is_active', true)->get();
        $roles = ['admin', 'cashier', 'courier', 'manager'];
        
        return view('admin.users.edit', compact('user', 'branches', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,cashier,courier,manager',
            'branch_id' => 'nullable|exists:branches,id',
            'phone' => 'nullable|string|max:15',
        ]);
        
        $data = $request->only(['name', 'email', 'role', 'branch_id', 'phone', 'address']);
        
        if ($request->password) {
            $request->validate(['password' => 'min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus admin terakhir');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }

    public function toggleActive($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();
        
        return redirect()->back()->with('success', 'Status user berhasil diperbarui');
    }
}