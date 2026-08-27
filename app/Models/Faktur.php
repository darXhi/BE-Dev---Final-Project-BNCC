<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faktur extends Model
{
    protected $fillable = [
        'user_id',
        'no_invoice',
        'alamat_pengiriman',
        'kode_pos',
        'total_harga',
    ];

    protected function casts(): array
    {
        return [
            'total_harga' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(FakturItem::class);
    }

    public function getTotalHargaFormatAttribute(): string
    {
        return 'Rp. '.number_format((float) $this->total_harga, 0, ',', '.');
    }
}
