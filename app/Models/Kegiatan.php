<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = ['judul','tanggal','lokasi','deskripsi']; // penting untuk create/update mass assignment
    protected $casts = ['tanggal' => 'date']; // biar otomatis jadi Carbon
}