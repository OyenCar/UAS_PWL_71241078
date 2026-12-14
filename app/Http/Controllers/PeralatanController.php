<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Seluruh aksi di sini dilindungi middleware 'admin' (lihat routes/web.php). */
class PeralatanController extends Controller
{
    private function rules(?Peralatan $p = null): array
    {
        return [
            'kode_alat' => ['required', 'string', 'max:8', Rule::unique('peralatan', 'kode_alat')->ignore($p?->id)],
            'nama_alat' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:64'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'string', 'max:255'],
        ];
    }

    public function store(Request $request)
    {
        Peralatan::create($request->validate($this->rules()));
        return redirect()->route('dashboard')->with('status', 'Peralatan berhasil ditambahkan.');
    }

    public function update(Request $request, Peralatan $peralatan)
    {
        $peralatan->update($request->validate($this->rules($peralatan)));
        return redirect()->route('dashboard')->with('status', 'Peralatan berhasil diperbarui.');
    }

    public function destroy(Peralatan $peralatan)
    {
        $peralatan->delete();
        return redirect()->route('dashboard')->with('status', 'Peralatan berhasil dihapus.');
    }
}
