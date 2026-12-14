<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tempat_kuliner', function (Blueprint $table) {
            $table->string('id_tempat', 10)->primary();
            $table->string('gambar');
            $table->string('nama_tempat', 100)->unique();
            $table->string('alamat', 255);
            $table->string('jenis_makanan', 50)->index();
            $table->string('jam_operasional', 20);
            $table->unsignedInteger('harga_mulai')->default(0);
            $table->string('fasilitas', 150)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tempat_kuliner');
    }
};
