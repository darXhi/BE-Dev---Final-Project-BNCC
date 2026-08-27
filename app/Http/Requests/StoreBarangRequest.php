<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'nama_barang' => ['required', 'string', 'min:5', 'max:80'],
            'harga' => ['required', 'integer', 'min:0'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'nama_barang.min' => 'Nama barang minimal 5 huruf.',
            'nama_barang.max' => 'Nama barang maksimal 80 huruf.',
            'harga.integer' => 'Harga barang harus berupa angka.',
            'jumlah.integer' => 'Jumlah barang harus berupa angka.',
            'foto.required' => 'Foto barang wajib diunggah.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
        ];
    }
}
