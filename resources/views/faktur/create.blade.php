@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h3 class="mb-3">Checkout</h3>

<div class="row">
    <div class="col-md-7">
        <div class="table-responsive">
            <table class="table bg-white align-middle">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Nama Barang x Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barangs as $barang)
                        @php $qty = $cart[$barang->id]; @endphp
                        <tr>
                            <td>{{ $barang->category->nama_kategori }}</td>
                            <td>{{ $barang->nama_barang }} x{{ $qty }}</td>
                            <td>Rp. {{ number_format($barang->harga * $qty, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end">Total</th>
                        <th>Rp. {{ number_format($total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Detail Pengiriman</h5>
                <form method="POST" action="{{ route('faktur.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman (10-100 huruf)</label>
                        <textarea name="alamat_pengiriman" rows="3" minlength="10" maxlength="100"
                                  class="form-control @error('alamat_pengiriman') is-invalid @enderror"
                                  required>{{ old('alamat_pengiriman') }}</textarea>
                        @error('alamat_pengiriman')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Pos (5 digit angka)</label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos') }}" maxlength="5" pattern="[0-9]{5}"
                               class="form-control @error('kode_pos') is-invalid @enderror" required>
                        @error('kode_pos')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-success w-100">Buat Faktur</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
