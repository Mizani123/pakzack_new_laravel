<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    // Papar borang untuk masukkan email
    public function showForgotForm()
    {
        return view('auth.forgot-password'); // ✅ pastikan view dalam folder auth
    }

    // Semak email — kalau jumpa, terus ke form reset
    public function verifyEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak dijumpai dalam sistem.']);
        }

        // ✅ Bagi data $email ke reset-password.blade.php
        return view('auth.reset-password', ['email' => $user->email]);
    }

    // Simpan password baru
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Ralat — akaun tidak dijumpai.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/auth')->with('success', 'Password berjaya ditetapkan semula! Sila login semula.');
    }
}
