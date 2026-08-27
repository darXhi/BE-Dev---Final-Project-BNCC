<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $barangs = Barang::with('category')->whereIn('id', array_keys($cart))->get();

        return view('cart.index', compact('barangs', 'cart'));
    }

    public function add(Request $request, Barang $barang)
    {
        if ($barang->isHabis()) {
            return back()->with('error', 'Barang sudah habis, silahkan tunggu hingga barang di-restock ulang.');
        }

        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $requestedQty = ($cart[$barang->id] ?? 0) + $quantity;

        if ($requestedQty > $barang->jumlah) {
            return back()->with('error', "Stok {$barang->nama_barang} tidak mencukupi. Barang sudah habis, silahkan tunggu hingga barang di-restock ulang.");
        }

        $cart[$barang->id] = $requestedQty;
        session(['cart' => $cart]);

        return back()->with('success', "{$barang->nama_barang} berhasil ditambahkan ke keranjang.");
    }

    public function update(Request $request, Barang $barang)
    {
        $quantity = (int) $request->input('quantity', 1);
        $cart = session('cart', []);

        if ($quantity <= 0) {
            unset($cart[$barang->id]);
        } elseif ($quantity > $barang->jumlah) {
            return back()->with('error', "Stok {$barang->nama_barang} tidak mencukupi. Barang sudah habis, silahkan tunggu hingga barang di-restock ulang.");
        } else {
            $cart[$barang->id] = $quantity;
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(Barang $barang)
    {
        $cart = session('cart', []);
        unset($cart[$barang->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Barang berhasil dihapus dari keranjang.');
    }
}
