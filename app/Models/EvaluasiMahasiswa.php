<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluasiMahasiswa extends Model
{
    protected $connection = 'mysql_p16';
    protected $fillable = ['nim', 'nama', 'kehadiran', 'nilai_tugas', 'nilai_uts', 'nilai_uas'];
}