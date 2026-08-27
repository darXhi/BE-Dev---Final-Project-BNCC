@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<h3 class="mb-3">Edit Barang</h3>

<div class="card shadow-sm" style="max-width:600px;">
    <div class="card-body">
        @if ($barang->foto_url)
            <img src="{{ $barang->foto_url }}" style="width:120px;height:120px;object-fit:cover;" class="rounded mb-3">
        @endif

        <form method="POST" action="{{ route('admin.barang.update', $barang) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $barang->category_id) == $category->id)>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Barang (5-80 huruf)</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}"
                       minlength="5" maxlength="80"
                       class="form-control @error('nama_barang') is-invalid @enderror" required>
                @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Barang (Rp.)</label>
                <div class="input-group">
                    <span class="input-group-text">Rp.</span>
                    <input type="number" name="harga" value="{{ old('harga', $barang->harga) }}" min="0"
                           class="form-control @error('harga') is-invalid @enderror" required>
                </div>
                @error('harga')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah Barang</label>
                <input type="number" name="jumlah" value="{{ old('jumlah', $barang->jumlah) }}" min="0"
                       class="form-control @error('jumlah') is-invalid @enderror" required>
                @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Foto Barang (kosongkan jika tidak diganti)</label>
                <input type="file" name="foto" accept="image/*"
                       class="form-control @error('foto') is-invalid @enderror">
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.barang.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection
