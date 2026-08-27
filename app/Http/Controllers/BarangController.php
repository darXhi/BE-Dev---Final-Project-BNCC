<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * The catalog page every visitor (guest or logged-in user) sees.
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('nama_kategori')->get();

        $barangs = Barang::with('category')
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->orderBy('nama_barang')
            ->get();

        return view('barang.index', compact('barangs', 'categories'));
    }

    public function show(Barang $barang)
    {
        $barang->load('category');

        return view('barang.show', compact('barang'));
    }
}
