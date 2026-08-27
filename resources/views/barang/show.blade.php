@extends('layouts.app')

@section('title', $barang->nama_barang)

@section('content')
<a href="{{ route('barang.index') }}" class="btn btn-link ps-0">&larr; Kembali ke katalog</a>

<div class="row">
    <div class="col-md-5">
        @if ($barang->foto_url)
            <img src="{{ $barang->foto_url }}" class="img-fluid rounded shadow-sm" alt="{{ $barang->nama_barang }}">
        @else
            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center rounded" style="height:280px;">
                <span class="text-muted">Tidak ada foto</span>
            </div>
        @endif
    </div>
    <div class="col-md-7">
        <span class="badge text-bg-secondary mb-2">{{ $barang->category->nama_kategori }}</span>
        <h3>{{ $barang->nama_barang }}</h3>
        <p class="fs-4 fw-bold">{{ $barang->harga_format }}</p>
        <p class="text-muted">Stok tersedia: {{ $barang->jumlah }}</p>

        @if ($barang->isHabis())
            <div class="alert alert-warning">
                Barang sudah habis, silahkan tunggu hingga barang di-restock ulang.
            </div>
        @endif

        @auth
            @if (!auth()->user()->isAdmin())
                <form method="POST" action="{{ route('cart.add', $barang) }}" class="d-flex gap-2" style="max-width:300px;">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ $barang->jumlah }}"
                           class="form-control" @disabled($barang->isHabis())>
                    <button class="btn btn-primary" @disabled($barang->isHabis())>+ Keranjang</button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Login untuk membeli</a>
        @endauth
    </div>
</div>
@endsection
