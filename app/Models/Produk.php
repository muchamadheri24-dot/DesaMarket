<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produk extends Model
{
    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_umkm',
        'id_kategori',
        'nama_produk',
        'foto_produk',
        'harga',
        'deskripsi_singkat',
        'deskripsi_lengkap',
        'status_publikasi',
        'tanggal_pembaruan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'tanggal_pembaruan' => 'datetime',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
}