<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBarangRequest;
use App\Http\Requests\UpdateBarangRequest;
use App\Models\Barang;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('category')->latest()->get();

        return view('admin.barang.index', compact('barangs'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        if ($categories->isEmpty()) {
            return redirect()->route('admin.kategori.create')
                ->with('error', 'Buat kategori terlebih dahulu sebelum menambahkan barang.');
        }

        return view('admin.barang.create', compact('categories'));
    }

    public function store(StoreBarangRequest $request)
    {
        $validated = $request->validated();
        $validated['foto'] = $request->file('foto')->store('barang', 'public');

        Barang::create($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('admin.barang.edit', compact('barang', 'categories'));
    }

    public function update(UpdateBarangRequest $request, Barang $barang)
    {
        $validated = $request->validated();

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
