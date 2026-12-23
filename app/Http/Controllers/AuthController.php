<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SellerRegistration;
use App\Models\BusinessDocument;
use App\Models\Notification;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin()) return redirect()->route('admin.dashboard');
            if ($user->isSeller()) {
                if ($user->account_status === 'pending') {
                    return redirect()->route('seller.registration.status');
                }
                return redirect()->route('seller.dashboard');
            }
            return redirect()->route('buyer.catalog');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->account_status === 'suspended') {
                Auth::logout();
                return back()->with('error', 'Akun Anda dinonaktifkan oleh administrator.');
            }

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang kembali, Admin!');
            }

            if ($user->isSeller()) {
                if ($user->account_status === 'pending') {
                    return redirect()->route('seller.registration.status')->with('warning', 'Pendaftaran toko Anda masih menunggu verifikasi atau persetujuan admin.');
                }
                return redirect()->intended(route('seller.dashboard'))->with('success', 'Selamat datang di Dashboard Toko Anda!');
            }

            return redirect()->intended(route('buyer.catalog'))->with('success', 'Selamat berbelanja di Marketplace UMKM UMC!');
        }

        return back()->with('error', 'Email atau kata sandi tidak cocok.')->withInput($request->only('email'));
    }

    public function showSellerRegister()
    {
        return view('auth.seller-register');
    }

    public function sellerRegister(Request $request)
    {
        $request->validate([
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'required|string|max:20',
            'business_name' => 'required|string|max:255',
            'business_category' => 'required|string|max:100',
            'business_description' => 'required|string',
            'business_address' => 'required|string',
            'operating_hours' => 'required|string|max:100',
            'document_type' => 'required|string|max:100',
            'business_photo' => 'nullable|image|max:2048',
            'document_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',

        ]);

        $businessPhotoPath = null;
        if ($request->hasFile('business_photo')) {
            $businessPhotoPath = $request->file('business_photo')->store('umkm_photos', 'public');
        }

        $documentFilePath = 'dokumen_default.pdf';
        if ($request->hasFile('document_file')) {
            $documentFilePath = $request->file('document_file')->store('seller_documents', 'public');
        }

        // 1. Create User as seller with 'pending' status
        $user = User::create([
            'name' => $request->owner_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'seller',
            'phone' => $request->phone,
            'account_status' => 'pending',
        ]);

        // 2. Create SellerRegistration
        $registration = SellerRegistration::create([
            'user_id' => $user->id,
            'owner_name' => $request->owner_name,
            'business_name' => $request->business_name,
            'business_category' => $request->business_category,
            'business_description' => $request->business_description,
            'business_address' => $request->business_address,
            'phone' => $request->phone,
            'operating_hours' => $request->operating_hours,
            'business_photo' => $businessPhotoPath,
            'registration_status' => 'Menunggu Persetujuan',
        ]);

        // 3. Create BusinessDocument record
        BusinessDocument::create([
            'registration_id' => $registration->id,
            'document_type' => $request->document_type,
            'document_file' => $documentFilePath,
            'verification_status' => 'pending',
        ]);

        // Notify Admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::send($admin->id, 'Pendaftaran Penjual Baru', "Penjual {$request->owner_name} ({$request->business_name}) mengajukan verifikasi toko baru.", 'registration', $registration->id);
        }

        Auth::login($user);

        return redirect()->route('seller.registration.status')->with('success', 'Pendaftaran berhasil dikirim! Akun Anda sedang menunggu verifikasi dari Admin UMC.');
    }

    public function sellerRegistrationStatus()
    {
        $user = Auth::user();
        if (!$user || !$user->isSeller()) {
            return redirect()->route('login');
        }

        $registration = $user->latestSellerRegistration;

        return view('auth.seller-status', compact('user', 'registration'));
    }

    public function googleSimulate()
    {
        return view('auth.google-simulate');
    }

    public function handleGoogleSimulate(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'name' => trim((string) $request->input('name')),
        ]);

        $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'required|string|min:2|max:255',
        ], [
            'email.required' => 'Email Google wajib diisi.',
            'email.email' => 'Format email Google tidak valid.',
            'email.max' => 'Email Google maksimal 255 karakter.',
            'name.required' => 'Nama akun Google wajib diisi.',
            'name.min' => 'Nama akun Google minimal 2 karakter.',
            'name.max' => 'Nama akun Google maksimal 255 karakter.',
        ]);

        $email = $request->email;
        $name = $request->name;

        // Check or create buyer
        $user = User::where('email', $email)->first();

        if ($user) {
            if ($user->account_status === 'suspended') {
                return back()->withInput($request->only('email', 'name'))
                    ->with('error', 'Akun Anda dinonaktifkan oleh administrator.');
            }

            if (!$user->isBuyer()) {
                return back()->withInput($request->only('email', 'name'))
                    ->with('error', 'Simulasi login Google hanya untuk akun pembeli. Silakan login menggunakan email dan kata sandi.');
            }
        } else {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'role' => 'buyer',
                'account_status' => 'active',
                'google_id' => 'google_' . md5($email),
                'password' => Hash::make(uniqid('umc_')),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('buyer.catalog')->with('success', "Berhasil masuk dengan akun Google: {$email}");
    }

    public function quickLogin($role)
    {
        $user = null;
        if ($role === 'buyer') {
            $user = User::where('role', 'buyer')->first();
        } elseif ($role === 'seller1') {
            $user = User::where('email', 'kantin.siti@umc.ac.id')->first();
        } elseif ($role === 'seller2') {
            $user = User::where('email', 'kopi.mahasiswa@umc.ac.id')->first();
        } elseif ($role === 'seller_pending') {
            $user = User::where('email', 'rina.craft@umc.ac.id')->first();
        } elseif ($role === 'admin') {
            $user = User::where('role', 'admin')->first();
        }

        if ($user) {
            Auth::login($user);
            if ($user->isAdmin()) return redirect()->route('admin.dashboard')->with('success', "Masuk cepat sebagai {$user->name} (Admin)");
            if ($user->isSeller()) {
                if ($user->account_status === 'pending') {
                    return redirect()->route('seller.registration.status')->with('info', "Masuk sebagai {$user->name} (Penjual Menunggu Verifikasi)");
                }
                return redirect()->route('seller.dashboard')->with('success', "Masuk cepat sebagai {$user->name} (Penjual)");
            }
            return redirect()->route('buyer.catalog')->with('success', "Masuk cepat sebagai {$user->name} (Pembeli)");
        }

        return redirect()->route('login')->with('error', 'Akun demo tidak ditemukan.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('buyer.catalog')->with('info', 'Anda telah berhasil keluar.');
    }
}
