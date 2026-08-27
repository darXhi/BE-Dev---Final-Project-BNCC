@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<h3 class="mb-3">Keranjang Belanja</h3>

@if ($barangs->isEmpty())
    <p class="text-muted">Keranjang Anda masih kosong. <a href="{{ route('barang.index') }}">Lihat katalog</a>.</p>
@else
    <div class="table-responsive">
        <table class="table align-middle bg-white">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Nama Barang</th>
                    <th>Harga Satuan</th>
                    <th style="width:140px;">Kuantitas</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach ($barangs as $barang)
                    @php
                        $qty = $cart[$barang->id];
                        $subtotal = $barang->harga * $qty;
                        $total += $subtotal;
                    @endphp
                    <tr>
                        <td>{{ $barang->category->nama_kategori }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->harga_format }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $barang) }}" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $qty }}" min="1" max="{{ $barang->jumlah }}"
                                       class="form-control form-control-sm">
                                <button class="btn btn-sm btn-outline-secondary">Ubah</button>
                            </form>
                        </td>
                        <td>Rp. {{ number_format($subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove', $barang) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total</th>
                    <th colspan="2">Rp. {{ number_format($total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <a href="{{ route('faktur.create') }}" class="btn btn-success">Lanjut ke Checkout &rarr;</a>
@endif
@endsection
