<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFakturRequest;
use App\Models\Barang;
use App\Models\Faktur;
use App\Models\FakturItem;
use Illuminate\Support\Facades\DB;

class FakturController extends Controller
{
    /**
     * Checkout form: shows cart items, quantities, subtotals and asks for
     * shipping address + postal code before generating the invoice.
     */
    public function create()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $barangs = Barang::with('category')->whereIn('id', array_keys($cart))->get();
        $total = $barangs->sum(fn (Barang $barang) => $barang->harga * $cart[$barang->id]);

        return view('faktur.create', compact('barangs', 'cart', 'total'));
    }

    public function store(StoreFakturRequest $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $barangs = Barang::with('category')->whereIn('id', array_keys($cart))->get();

        foreach ($barangs as $barang) {
            if ($cart[$barang->id] > $barang->jumlah) {
                return back()->with('error', "Stok {$barang->nama_barang} tidak mencukupi. Barang sudah habis, silahkan tunggu hingga barang di-restock ulang.");
            }
        }

        $validated = $request->validated();

        $faktur = DB::transaction(function () use ($validated, $barangs, $cart) {
            $faktur = Faktur::create([
                'user_id' => auth()->id(),
                'no_invoice' => $this->generateNoInvoice(),
                'alamat_pengiriman' => $validated['alamat_pengiriman'],
                'kode_pos' => $validated['kode_pos'],
                'total_harga' => 0,
            ]);

            $total = 0;

            foreach ($barangs as $barang) {
                $quantity = $cart[$barang->id];
                $subtotal = $barang->harga * $quantity;
                $total += $subtotal;

                FakturItem::create([
                    'faktur_id' => $faktur->id,
                    'barang_id' => $barang->id,
                    'nama_kategori' => $barang->category->nama_kategori,
                    'nama_barang' => $barang->nama_barang,
                    'quantity' => $quantity,
                    'harga_satuan' => $barang->harga,
                    'subtotal' => $subtotal,
                ]);

                $barang->decrement('jumlah', $quantity);
            }

            $faktur->update(['total_harga' => $total]);

            return $faktur;
        });

        session()->forget('cart');

        return redirect()->route('faktur.show', $faktur)->with('success', 'Faktur berhasil dibuat.');
    }

    /**
     * Dedicated, printable invoice/receipt page.
     */
    public function show(Faktur $faktur)
    {
        abort_unless($faktur->user_id === auth()->id() || auth()->user()->isAdmin(), 403);

        $faktur->load('items');

        return view('faktur.show', compact('faktur'));
    }

    private function generateNoInvoice(): string
    {
        $date = now()->format('Ymd');
        $countToday = Faktur::whereDate('created_at', now()->toDateString())->count() + 1;

        return 'INV-'.$date.'-'.str_pad((string) $countToday, 4, '0', STR_PAD_LEFT);
    }
}
