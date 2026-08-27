<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:40'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                'unique:users,email',
                'regex:/@gmail\.com$/i',
            ],
            'password' => ['required', 'string', 'min:6', 'max:12', 'confirmed'],
            'nomor_hp' => ['required', 'string', 'regex:/^08[0-9]{7,13}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.min' => 'Nama lengkap minimal 3 huruf.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 40 huruf.',
            'email.regex' => 'Email harus menggunakan domain @gmail.com.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 huruf.',
            'password.max' => 'Password maksimal 12 huruf.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'nomor_hp.regex' => 'Nomor HP harus diawali dengan 08 dan berupa angka.',
        ];
    }
}
