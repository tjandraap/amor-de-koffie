<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->enum('order_type', ['Makan Di Sini', 'Dibawa Pulang']);
            $table->string('table_number')->nullable();
            $table->text('address')->nullable();
            $table->integer('subtotal');
            $table->integer('shipping_fee')->default(0);
            $table->integer('tax');
            $table->integer('total');
            $table->enum('payment_method', ['Cash', 'QRIS', 'E-Wallet']);
            $table->enum('status', ['pending', 'processing', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};