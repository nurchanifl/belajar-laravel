<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangDesa extends Model
{
    // Karena nama tabel kita 'tentang_desa' (bukan 'tentang_desas')
    protected $table = 'tentang_desa';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',   // simpan path gambar (mis. 'images/desa.jpg' atau 'tentang/gambar.jpg')
    ];
}