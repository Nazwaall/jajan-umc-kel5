<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Check if user is suspended
        if ($user->account_status === 'suspended') {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Akun Anda dinonaktifkan oleh administrator.');
        }

        // Special check for seller: if user role is seller but status is pending
        if (in_array('seller', $roles) && $user->role === 'seller') {
            if ($user->account_status === 'pending') {
                return redirect()->route('seller.registration.status')->with('warning', 'Pendaftaran toko Anda masih menunggu verifikasi atau persetujuan admin.');
            }
        }

        if (!in_array($user->role, $roles)) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki wewenang untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
