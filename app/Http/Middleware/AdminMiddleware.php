<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    protected int $timeout = 15;

    public function handle(Request $request, Closure $next, string $role = null)
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin) {
            return redirect()->route('admin.login');
        }

        $lastActivity = session('admin_last_activity');

        if ($lastActivity && now()->diffInMinutes($lastActivity) >= $this->timeout) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')
                ->withErrors(['message' => 'Session habis setelah ' . $this->timeout . ' menit tidak aktif.']);
        }

        session(['admin_last_activity' => now()]);

        if ($role && $admin->role !== $role) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
