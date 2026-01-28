<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Menangani proses autentikasi (Login).
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        // Mengambil input email dan password dari form login
        $inputEmail = $request->input('email');
        $inputPassword = $request->input('password');
        $remember = $request->boolean('remember');

        // ---------------------------------------------------------
        // 1. LOGIN ADMIN (Menggunakan Guard 'admin')
        // ---------------------------------------------------------
        if (Auth::guard('admin')->attempt(['email' => $inputEmail, 'password' => $inputPassword], $remember)) {

            RateLimiter::clear($request->throttleKey());
            $request->session()->regenerate();
            
            Log::info('Admin Login Success: ' . $inputEmail);

            return redirect()->route('admin.dashboard');
        }

        // ---------------------------------------------------------
        // 2. LOGIN USER/MAHASISWA (Menggunakan Guard 'web')
        // ---------------------------------------------------------
        if (Auth::guard('web')->attempt(['email' => $inputEmail, 'password' => $inputPassword], $remember)) {

            RateLimiter::clear($request->throttleKey());
            $request->session()->regenerate();
            
            Log::info('User/Mahasiswa Login Success: ' . $inputEmail);

            // Redirect ke dashboard user atau halaman pendaftaran
            return redirect()->intended(route('dashboard'));
        }

        // ---------------------------------------------------------
        // 3. JIKA SEMUA GAGAL
        // ---------------------------------------------------------
        RateLimiter::hit($request->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    /**
     * Menangani proses logout.
     */
    public function destroy(Request $request)
    {
        // Logout dari guard admin jika login sebagai admin
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        // Logout dari guard web jika login sebagai user
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        // Bersihkan Session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Cek jika request adalah AJAX (untuk sweetalert/javascript)
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil',
                'redirect' => url('/login')
            ]);
        }

        return redirect('/');
    }
}