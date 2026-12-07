<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diskusi extends Model
{
    protected $fillable = ['pengirim', 'isi_diskusi'];
}