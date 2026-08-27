<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faktur_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faktur_id')->constrained()->cascadeOnDelete();
            $table->foreignId('barang_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_kategori'); // snapshot at time of purchase
            $table->string('nama_barang');   // snapshot at time of purchase
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('harga_satuan');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faktur_items');
    }
};
