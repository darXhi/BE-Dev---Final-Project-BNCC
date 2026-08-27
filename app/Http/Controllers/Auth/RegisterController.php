<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Only regular users can self-register here. Admins are never created
     * through this form - see database/seeders/AdminSeeder.php.
     */
    public function store(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'nomor_hp' => $validated['nomor_hp'],
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('barang.index')->with('success', 'Registrasi berhasil, selamat datang!');
    }
}
