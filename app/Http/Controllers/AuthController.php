<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        // Tampilkan form login
        return view('auth.login');
    }

    public function login(Request $request)
    {
        \Log::info('Login attempt', ['email' => $request->email]);

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            \Log::info('Login successful for', ['email' => $user->email, 'role' => $user->role]);

            Auth::login($user);

            // Simpan waktu login terakhir
            session(['last_login' => now()]);

            return redirect()->route('pelanggan.index')
                ->with('success', 'Login berhasil!');
        }

        \Log::warning('Login failed', ['email' => $request->email]);
        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.index'); // redirect ke login setelah logout
    }
}
