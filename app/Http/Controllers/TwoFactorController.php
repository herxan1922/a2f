<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    /**
     * Tampilkan form untuk input kode OTP
     */
    public function index()
    {
        return view('auth.two-factor');
    }

    /**
     * Proses verifikasi kode OTP
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        if ($request->code == Auth::user()->two_factor_code) {
            // Set flag session untuk aktifkan fitur setelah OTP
            session(['2fa_passed' => true]);

            // Reset kode OTP agar tidak bisa dipakai ulang
            Auth::user()->resetTwoFactorCode();

            return redirect()->route('dashboard')->with('message', 'Two-factor authentication passed.');
        }

        return redirect()->route('two-factor.index')->with('error', 'The two-factor code is incorrect.');
    }
}
