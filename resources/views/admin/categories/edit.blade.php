@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<h3 class="mb-3">Edit Kategori</h3>

<div class="card shadow-sm" style="max-width:500px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.kategori.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $category->nama_kategori) }}"
                       class="form-control @error('nama_kategori') is-invalid @enderror" required>
                @error('nama_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-link">Batal</a>
        </form>
    </div>
</div>
@endsection
