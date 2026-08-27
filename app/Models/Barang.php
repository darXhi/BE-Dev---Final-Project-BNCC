<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'category_id',
        'nama_barang',
        'harga',
        'jumlah',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'jumlah' => 'integer',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function fakturItems()
    {
        return $this->hasMany(FakturItem::class);
    }

    public function isHabis(): bool
    {
        return $this->jumlah <= 0;
    }

    /**
     * Rp. formatted price, e.g. "Rp. 25.000" - used in the Blade views.
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp. '.number_format((float) $this->harga, 0, ',', '.');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }
}
