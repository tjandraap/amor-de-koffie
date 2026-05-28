<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade'); // Jika order dihapus, itemnya ikut terhapus
            $table->string('menu_name');      // Nama menu saat dipesan
            $table->integer('menu_price');    // Harga menu saat dipesan
            $table->integer('quantity');      // Jumlah pesanan
            $table->integer('subtotal');      // price * quantity
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};