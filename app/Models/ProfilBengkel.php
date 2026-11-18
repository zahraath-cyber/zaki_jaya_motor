<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilBengkel extends Model
{
    protected $table = 'profil_bengkel';

    protected $fillable = [
        'nama_bengkel',
        'slogan',
        'deskripsi',
        'sejarah',
        'visi',
        'misi',
        'whatsapp',
        'email',
        'alamat',
    ];

    const UPDATED_AT = null;
}
