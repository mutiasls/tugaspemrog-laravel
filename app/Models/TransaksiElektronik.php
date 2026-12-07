<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiElektronik extends Model
{
    protected $connection = 'mysql_p17';
    protected $fillable = ['kode_transaksi', 'tanggal', 'nama_pelanggan', 'kategori', 'nama_produk', 'jumlah', 'harga_satuan'];
}