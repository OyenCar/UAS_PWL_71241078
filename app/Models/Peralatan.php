<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peralatan extends Model
{
    protected $table = 'peralatan';
    public $timestamps = false;
    protected $fillable = ['kode_alat', 'nama_alat', 'kategori', 'stok', 'kondisi'];

    public function transaksi()
    {
        return $this->hasMany(TransaksiPeminjaman::class, 'peralatan_id');
    }
}
