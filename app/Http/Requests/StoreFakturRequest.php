<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFakturRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alamat_pengiriman' => ['required', 'string', 'min:10', 'max:100'],
            'kode_pos' => ['required', 'string', 'regex:/^[0-9]{5}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'alamat_pengiriman.min' => 'Alamat pengiriman minimal 10 huruf.',
            'alamat_pengiriman.max' => 'Alamat pengiriman maksimal 100 huruf.',
            'kode_pos.regex' => 'Kode pos harus terdiri dari 5 digit angka.',
        ];
    }
}
