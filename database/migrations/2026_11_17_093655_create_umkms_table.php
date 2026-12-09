<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkms', function (Blueprint $table) {
            $table->increments('id_umkm');
            $table->string('nama_usaha', 150);
            $table->string('nama_pemilik', 100);
            $table->text('alamat');
            $table->string('no_whatsapp', 20);
            $table->text('deskripsi_usaha')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->date('tanggal_pendaftaran')->useCurrent();
            $table->enum('status_verifikasi', [
                'menunggu',
                'terverifikasi',
                'ditolak'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};
