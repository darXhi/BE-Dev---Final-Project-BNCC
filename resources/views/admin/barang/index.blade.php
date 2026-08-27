@extends('layouts.app')

@section('title', 'Kelola Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Kelola Barang</h3>
    <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
</div>

<div class="table-responsive">
    <table class="table bg-white align-middle">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Kategori</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th style="width:180px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangs as $barang)
                <tr>
                    <td>
                        @if ($barang->foto_url)
                            <img src="{{ $barang->foto_url }}" style="width:60px;height:60px;object-fit:cover;" class="rounded">
                        @else
                            <span class="text-muted small">Tidak ada</span>
                        @endif
                    </td>
                    <td>{{ $barang->category->nama_kategori }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->harga_format }}</td>
                    <td>
                        {{ $barang->jumlah }}
                        @if ($barang->isHabis())
                            <span class="badge text-bg-danger">Habis</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.barang.edit', $barang) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="POST" action="{{ route('admin.barang.destroy', $barang) }}" class="d-inline"
                              onsubmit="return confirm('Hapus barang ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Belum ada barang.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
