<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanPraktikum extends Model
{
    protected $fillable = ['nim_praktikan', 'nama_praktikan', 'tautan_dokumentasi', 'laporan_kendala'];
}