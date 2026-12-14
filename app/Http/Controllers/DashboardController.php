<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $peralatan = Peralatan::orderBy('kode_alat')->get();

        $transaksi = TransaksiPeminjaman::with(['user', 'peralatan'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->get();

        $editAlat = $user->isAdmin() && $request->filled('editAlat')
            ? Peralatan::find($request->editAlat) : null;

        $editTransaksi = null;
        if ($request->filled('editTransaksi')) {
            $editTransaksi = TransaksiPeminjaman::find($request->editTransaksi);
            if ($editTransaksi) {
                $this->authorize('update', $editTransaksi);
            }
        }

        $anggota = $user->isAdmin() ? User::orderBy('name')->get() : collect();
        return view('dashboard', compact('user', 'peralatan', 'transaksi', 'editAlat', 'editTransaksi', 'anggota'));
    }
}
