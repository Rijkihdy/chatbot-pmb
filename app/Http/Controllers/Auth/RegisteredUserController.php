<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Menangani request registrasi.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        // Validasi inputan
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:5', 'unique:users'], // Validasi username
            'whatsapp' => ['required', 'string', 'max:15', 'unique:users'], // Validasi nomor WhatsApp
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'], // Validasi email
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
    
        // Membuat pengguna baru
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,  // Menyimpan username
            'whatsapp' => $request->whatsapp,  // Menyimpan nomor WhatsApp
            'email' => $request->email,  // Menyimpan email
            'password' => Hash::make($request->password),
        ]);
    
        // Men-trigger event Registered
        event(new Registered($user));
        $user->assignRole('user'); 
        // Login otomatis setelah registrasi
        Auth::login($user);
    
        // Redirect ke dashboard atau halaman lain setelah berhasil registrasi
        return redirect(route('dashboard', absolute: false));
    }
    
}
