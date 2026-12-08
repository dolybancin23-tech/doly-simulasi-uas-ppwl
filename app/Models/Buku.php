<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'books';
    protected $fillable = [
        'judul',
        'penulis',
        'kategori',
        'harga',
        'tgl_terbit',
        'cover'
    ];
    protected $casts = [
        'tgl_terbit' => 'date'
    ];
}
