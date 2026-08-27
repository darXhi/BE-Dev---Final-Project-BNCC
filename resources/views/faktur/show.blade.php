@extends('layouts.app')

@section('title', 'Faktur '.$faktur->no_invoice)

@push('styles')
<style>
    @media print {
        .no-print { display: none !important; }
        .navbar { display: none !important; }
    }
</style>
@endpush

@section('content')
<div class="no-print mb-3 d-flex justify-content-between">
    <a href="{{ route('barang.index') }}" class="btn btn-link ps-0">&larr; Kembali ke katalog</a>
    <button onclick="window.print()" class="btn btn-primary">Cetak Faktur</button>
</div>

<div class="card shadow-sm mx-auto" style="max-width:650px;">
    <div class="card-body">
        <div class="text-center mb-4">
            <h4 class="mb-0">PT MEKSIKO</h4>
            <p class="text-muted mb-0">Struk / Faktur Pembelian</p>
        </div>

        <table class="table table-borderless mb-3">
            <tr>
                <td>No. Invoice</td>
                <td class="fw-bold">: {{ $faktur->no_invoice }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: {{ $faktur->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Nama Pembeli</td>
                <td>: {{ $faktur->user->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Alamat Pengiriman</td>
                <td>: {{ $faktur->alamat_pengiriman }}</td>
            </tr>
            <tr>
                <td>Kode Pos</td>
                <td>: {{ $faktur->kode_pos }}</td>
            </tr>
        </table>

        <table class="table">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($faktur->items as $item)
                    <tr>
                        <td>{{ $item->nama_kategori }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">{{ $item->harga_satuan_format }}</td>
                        <td class="text-end">{{ $item->subtotal_format }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total Harga</th>
                    <th class="text-end">{{ $faktur->total_harga_format }}</th>
                </tr>
            </tfoot>
        </table>

        <p class="text-center text-muted small mt-4 mb-0">Terima kasih telah berbelanja di PT Meksiko.</p>
    </div>
</div>
@endsection
