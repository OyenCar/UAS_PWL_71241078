<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPeminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function pdf(Request $request)
    {
        $user = $request->user();

        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->orderBy('tanggal_pinjam')
            ->get();

        return Pdf::loadView('laporan.pdf', [
            'transaksi' => $transaksi,
            'user' => $user,
            'dicetak' => now(),
        ])->setPaper('a4', 'landscape')->stream('laporan.pdf');
    }
}
