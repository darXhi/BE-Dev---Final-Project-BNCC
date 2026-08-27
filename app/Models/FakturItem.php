<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FakturItem extends Model
{
    protected $fillable = [
        'faktur_id',
        'barang_id',
        'nama_kategori',
        'nama_barang',
        'quantity',
        'harga_satuan',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'harga_satuan' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function faktur()
    {
        return $this->belongsTo(Faktur::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function getHargaSatuanFormatAttribute(): string
    {
        return 'Rp. '.number_format((float) $this->harga_satuan, 0, ',', '.');
    }

    public function getSubtotalFormatAttribute(): string
    {
        return 'Rp. '.number_format((float) $this->subtotal, 0, ',', '.');
    }
}
