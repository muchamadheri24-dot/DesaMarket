<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->increments('id_produk');

            $table->unsignedInteger('id_umkm');
            $table->unsignedInteger('id_kategori');

            $table->string('nama_produk', 150);
            $table->string('foto_produk', 255)->nullable();

            $table->decimal('harga', 12, 2)->default(0.00);

            $table->string('deskripsi_singkat', 255)->nullable();
            $table->text('deskripsi_lengkap')->nullable();

            $table->enum('status_publikasi', [
                'draft',
                'aktif',
                'dipublikasikan',
                'nonaktif'
            ])->default('draft');

            $table->timestamp('tanggal_pembaruan')->nullable();

            $table->timestamps();

            $table->foreign('id_umkm')
                ->references('id_umkm')
                ->on('umkms')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};