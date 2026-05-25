<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('struks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko');
            $table->date('tanggal');
            $table->time('waktu');
            $table->integer('total_harga');
            $table->text('item_details')->nullable();
            $table->string('kategori')->default('Belanja kebunian');
            $table->string('gambar_path')->nullable(); // untuk simpan foto struk
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('struks');
    }
};