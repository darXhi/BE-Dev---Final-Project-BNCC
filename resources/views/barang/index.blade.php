@extends('layouts.app')

@section('title', 'Katalog Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Katalog Barang</h3>
    @auth
        @if (!auth()->user()->isAdmin())
            <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">
                Keranjang ({{ count(session('cart', [])) }})
            </a>
        @endif
    @endauth
</div>

<form method="GET" action="{{ route('barang.index') }}" class="row g-2 mb-4">
    <div class="col-auto">
        <select name="category_id" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>
</form>

<div class="row row-cols-1 row-cols-md-3 g-4">
    @forelse ($barangs as $barang)
        <div class="col">
            <div class="card h-100 shadow-sm">
                @if ($barang->foto_url)
                    <img src="{{ $barang->foto_url }}" class="card-img-top" style="height:180px;object-fit:cover;" alt="{{ $barang->nama_barang }}">
                @else
                    <div class="bg-secondary-subtle d-flex align-items-center justify-content-center" style="height:180px;">
                        <span class="text-muted">Tidak ada foto</span>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-secondary mb-2 align-self-start">{{ $barang->category->nama_kategori }}</span>
                    <h5 class="card-title">{{ $barang->nama_barang }}</h5>
                    <p class="card-text fw-bold">{{ $barang->harga_format }}</p>
                    <p class="card-text small text-muted">Stok: {{ $barang->jumlah }}</p>

                    @if ($barang->isHabis())
                        <div class="alert alert-warning py-1 px-2 small mb-2">
                            Barang sudah habis, silahkan tunggu hingga barang di-restock ulang.
                        </div>
                    @endif

                    <div class="mt-auto">
                        @auth
                            @if (!auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('cart.add', $barang) }}" class="d-flex gap-2">
                                    @csrf
                                    <input type="number" name="quantity" value="1" min="1" max="{{ $barang->jumlah }}"
                                           class="form-control form-control-sm" style="width:80px;"
                                           @disabled($barang->isHabis())>
                                    <button class="btn btn-primary btn-sm w-100" @disabled($barang->isHabis())>
                                        + Keranjang
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm w-100">
                                Login untuk membeli
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada barang.</p>
    @endforelse
</div>
@endsection
