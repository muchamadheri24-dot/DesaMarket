<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiWebsite extends Model
{
    protected $table = 'informasi_website';

    protected $primaryKey = 'id_info';

    protected $fillable = [
        'nama_website',
        'deskripsi_website',
        'whatsapp_admin',
    ];
}
