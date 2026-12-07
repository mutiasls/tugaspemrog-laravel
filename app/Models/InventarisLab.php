<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventarisLab extends Model
{
    protected $fillable = ['kode_alat', 'nama_perangkat', 'lokasi_ruang', 'kondisi'];
}