<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        // Jika sudah masuk tahap OTP
        if ($request->session()->has('otp_user_id')) {
            $user = \App\Models\User::find($request->session()->get('otp_user_id'));

            if (!$user) {
                return response()->json(['error' => 'User tidak ditemukan']);
            }

            if ($user->two_factor_code !== $request->otp) {
                return response()->json(['error' => 'Kode OTP salah']);
            }

            if ($user->two_factor_expires_at && $user->two_factor_expires_at->isPast()) {
                return response()->json(['error' => 'Kode OTP kadaluarsa']);
            }

            // Login user & hapus OTP
            Auth::login($user);
            $request->session()->forget(['otp_user_id', 'otp_required']);
            $user->resetTwoFactorCode();

            // Kirim HTML dashboard langsung
            $html = view('dashboard')->render();

            return response()->json([
                'step' => 'dashboard',
                'html' => $html
            ]);
        }

        // Tahap pertama: verifikasi email/password
        $request->authenticate();
        $user = Auth::user();

        Auth::logout(); // Logout dulu sampai OTP valid

        // Generate & kirim OTP
        $user->generateTwoFactorCode();

        // Simpan user_id untuk tahap OTP
        $request->session()->put('otp_user_id', $user->id);
        $request->session()->put('otp_required', true);

        return response()->json([
            'step' => 'otp',
            'message' => 'Masukkan kode OTP yang telah dikirim ke email Anda.'
        ]);
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
