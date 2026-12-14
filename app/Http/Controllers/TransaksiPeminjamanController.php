<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiPeminjamanController extends Controller
{
    private function rules(): array
    {
        return [
            'peralatan_id' => ['required', 'exists:peralatan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'user_id' => ['nullable', 'exists:users,id'],
        ];
    }

    /** Ambil alat dengan row lock, lalu kurangi stok (gagal bila tidak cukup). */
    private function kurangiStok(int $peralatanId, int $jumlah): void
    {
        $alat = Peralatan::lockForUpdate()->findOrFail($peralatanId);
        if ($alat->stok < $jumlah) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok {$alat->nama_alat} tidak mencukupi (tersisa {$alat->stok}).",
            ]);
        }
        $alat->decrement('stok', $jumlah);
    }

    private function kembalikanStok(int $peralatanId, int $jumlah): void
    {
        Peralatan::lockForUpdate()->findOrFail($peralatanId)->increment('stok', $jumlah);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        // Anggota selalu meminjam atas namanya sendiri; hanya admin yang boleh memilih peminjam.
        $data['user_id'] = $request->user()->isAdmin() && ! empty($data['user_id'])
            ? $data['user_id'] : $request->user()->id;

        DB::transaction(function () use ($data) {
            $this->kurangiStok($data['peralatan_id'], $data['jumlah']);
            TransaksiPeminjaman::create($data + ['status' => 'dipinjam']);
        });

        return redirect()->route('dashboard')->with('status', 'Peminjaman dicatat, stok berkurang.');
    }

    public function update(Request $request, TransaksiPeminjaman $transaksi)
    {
        $this->authorize('update', $transaksi);

        if ($transaksi->status !== 'dipinjam') {
            return redirect()->route('dashboard')->withErrors(['transaksi' => 'Transaksi yang sudah dikembalikan tidak dapat diubah.']);
        }

        $data = $request->validate($this->rules());
        unset($data['user_id']); // pemilik transaksi tidak dapat dialihkan

        DB::transaction(function () use ($transaksi, $data) {
            $this->kembalikanStok($transaksi->peralatan_id, $transaksi->jumlah);
            $this->kurangiStok($data['peralatan_id'], $data['jumlah']);
            $transaksi->update($data);
        });

        return redirect()->route('dashboard')->with('status', 'Transaksi diperbarui, stok disesuaikan.');
    }

    public function kembali(TransaksiPeminjaman $transaksi)
    {
        $this->authorize('update', $transaksi);

        if ($transaksi->status === 'dipinjam') {
            DB::transaction(function () use ($transaksi) {
                $this->kembalikanStok($transaksi->peralatan_id, $transaksi->jumlah);
                $transaksi->update(['status' => 'dikembalikan', 'tanggal_kembali' => now()->toDateString()]);
            });
        }

        return redirect()->route('dashboard')->with('status', 'Alat dikembalikan, stok bertambah.');
    }

    public function destroy(TransaksiPeminjaman $transaksi)
    {
        $this->authorize('delete', $transaksi);

        DB::transaction(function () use ($transaksi) {
            if ($transaksi->status === 'dipinjam') {
                $this->kembalikanStok($transaksi->peralatan_id, $transaksi->jumlah);
            }
            $transaksi->delete();
        });

        return redirect()->route('dashboard')->with('status', 'Transaksi dihapus.');
    }
}
