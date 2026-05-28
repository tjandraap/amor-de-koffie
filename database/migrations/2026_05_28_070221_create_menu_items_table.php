<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('menu_items', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // Nama kopi
    $table->text('description'); // Deskripsi
    $table->integer('price'); // Harga
    $table->string('image')->nullable(); // Nama file gambar
    $table->boolean('is_signature')->default(false); // Chef's Signature?
    $table->boolean('is_active')->default(true); // Tampil di web?
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
