<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $table = 'umkms';

    protected $primaryKey = 'id_umkm';

    protected $fillable = [
        'nama_usaha',
        'nama_pemilik',
        'alamat',
        'no_whatsapp',
        'deskripsi_usaha',
        'latitude',
        'longitude',
        'tanggal_pendaftaran',
        'status_verifikasi',
    ];

    protected $casts = [
        'tanggal_pendaftaran' => 'date',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function produk()
{
    return $this->hasMany(
        \App\Models\Produk::class,
        'id_umkm',
        'id_umkm'
    );
}
}
