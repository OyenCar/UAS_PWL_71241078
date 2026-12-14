<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPeminjaman extends Model
{
    protected $table = 'transaksi_peminjaman';
    protected $fillable = ['user_id', 'peralatan_id', 'jumlah', 'tanggal_pinjam', 'tanggal_kembali', 'status'];
    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peralatan()
    {
        return $this->belongsTo(Peralatan::class, 'peralatan_id');
    }
}
