<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class AdminManagementController extends Controller
{
    // List semua admin kecuali superadmin sendiri
    public function index()
    {
        $admins = Admin::where('id','!=', Auth::guard('admin')->id())->get();
        return view('admin.admin.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:6',
        ]);

        Admin::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('admin.admin.index')
            ->with('success', 'Admin berhasil ditambahkan');
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'username' => 'required',
            'email' => "required|email|unique:admins,email,{$id}",
        ]);

        $admin->username = $request->username;
        $admin->email = $request->email;

        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('admin.admin.index')
            ->with('success', 'Admin berhasil diperbarui');
    }

    public function destroy($id)
    {
        if ($id == Auth::guard('admin')->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri');
        }

        Admin::findOrFail($id)->delete();
        return back()->with('success', 'Admin dihapus');
    }
}
