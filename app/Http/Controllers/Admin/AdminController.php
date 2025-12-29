<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin;
use App\Models\Bidang;
use App\Models\Instansi;
use App\Models\Layanan;
use App\Models\Persyaratan;
use App\Models\Konten;
use App\Models\Sarana;

class AdminController extends Controller
{
    // Halaman login
    public function loginPage()
    {
        return view('admin.login');
    }

    // Login admin
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('admin')->attempt($request->only('username', 'password'))) {

            $request->session()->regenerate();

            // WAJIB
            session(['admin_last_activity' => now()]);

            return redirect()->route('admin.dashboard');
        }


        return back()->withErrors(['username' => 'Username atau password salah.']);
    }

    // Logout admin
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    // Dashboard admin
    public function dashboard()
    {
        $total_admin    = Admin::count();
        $total_bidang   = Bidang::count();
        $total_instansi = Instansi::count();
        $total_layanan  = Layanan::count();
        $total_syarat   = Persyaratan::count();
        $total_konten   = Konten::count();
        $total_sarana   = Sarana::count();

        return view('admin.dashboard', compact(
            'total_admin',
            'total_bidang',
            'total_instansi',
            'total_layanan',
            'total_syarat',
            'total_konten',
            'total_sarana'
        ));
    }

    // Profil admin
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id,
            'email'    => 'required|email|unique:admins,email,' . $admin->id,
            'password' => 'nullable|min:6',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto
        if ($request->hasFile('foto')) {
            if ($admin->foto && Storage::exists('public/admin/' . $admin->foto)) {
                Storage::delete('public/admin/' . $admin->foto);
            }
            $path = $request->file('foto')->store('public/admin');
            $admin->foto = basename($path);
        }

        // Update password jika diisi
        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        $admin->username = $request->username;
        $admin->email    = $request->email;
        $admin->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
