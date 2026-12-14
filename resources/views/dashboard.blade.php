<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard {{ $user->name }} ({{ $user->peran }})
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 bg-red-100 text-red-800 rounded">
                    <ul class="list-disc ml-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-3">Data Peralatan</h3>

                @if ($user->isAdmin())
                    <form method="POST"
                          action="{{ $editAlat ? route('peralatan.update', $editAlat) : route('peralatan.store') }}"
                          class="grid grid-cols-2 md:grid-cols-6 gap-2 mb-4 items-end">
                        @csrf
                        @if ($editAlat) @method('PUT') @endif

                        <input name="kode_alat" placeholder="Kode (maks 8)" maxlength="8" required value="{{ old('kode_alat', $editAlat?->kode_alat) }}">
                        <input name="nama_alat" placeholder="Nama alat" required value="{{ old('nama_alat', $editAlat?->nama_alat) }}">
                        <input name="kategori" placeholder="Kategori" required value="{{ old('kategori', $editAlat?->kategori) }}">
                        <input type="number" min="0" name="stok" placeholder="Stok" required value="{{ old('stok', $editAlat?->stok) }}">
                        <input name="kondisi" placeholder="Kondisi" required value="{{ old('kondisi', $editAlat?->kondisi) }}">
                        <div>
                            <button style="background-color: green" >{{ $editAlat ? 'Simpan' : 'Tambah' }}</button>
                            @if ($editAlat) <a href="{{ route('dashboard') }}" class="text-xs underline ml-1">Batal</a> @endif
                        </div>
                    </form>
                @endif

                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100"><tr>
                        <th class="p-2">Kode</th><th class="p-2">Nama</th><th class="p-2">Kategori</th>
                        <th class="p-2">Stok</th><th class="p-2">Kondisi</th>@if ($user->isAdmin())<th class="p-2">Aksi</th>@endif
                    </tr></thead>
                    <tbody>
                    @forelse ($peralatan as $a)
                        <tr class="border-t">
                            <td class="p-2">{{ $a->kode_alat }}</td><td class="p-2">{{ $a->nama_alat }}</td>
                            <td class="p-2">{{ $a->kategori }}</td><td class="p-2">{{ $a->stok }}</td><td class="p-2">{{ $a->kondisi }}</td>
                            @if ($user->isAdmin())
                                <td class="p-2 flex gap-2">
                                    <a href="{{ route('dashboard', ['editAlat' => $a->id]) }}">Edit</a>
                                    <form method="POST" action="{{ route('peralatan.destroy', $a) }}" onsubmit="return confirm('Hapus peralatan ini?')">
                                        @csrf @method('DELETE')
                                        <button>Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-2 text-gray-500">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-3 " >
                    <h3 class="font-semibold text-lg">Transaksi Peminjaman {{ $user->isAdmin() ? '(semua)' : '(milik saya)' }}</h3>
                    <a href="{{ route('laporan.pdf') }}" target="_blank" style="background-color: green">Cetak Laporan PDF</a>
                </div>

                <form method="POST"
                      action="{{ $editTransaksi ? route('transaksi.update', $editTransaksi) : route('transaksi.store') }}"
                      class="grid grid-cols-2 md:grid-cols-6 gap-2 mb-4 items-end">
                    @csrf
                    @if ($editTransaksi) @method('PUT') @endif
                    @if ($user->isAdmin() && ! $editTransaksi)
                        <select name="user_id">
                            @foreach ($anggota as $u)
                                <option value="{{ $u->id }}" @selected(old('user_id', $user->id) == $u->id)>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <select name="peralatan_id" required>
                        @foreach ($peralatan as $a)
                            <option value="{{ $a->id }}" @selected(old('peralatan_id', $editTransaksi?->peralatan_id) == $a->id)>{{ $a->nama_alat }} (stok {{ $a->stok }})</option>
                        @endforeach
                    </select>
                    <input type="number" min="1" name="jumlah" placeholder="Jumlah" required value="{{ old('jumlah', $editTransaksi?->jumlah) }}">
                    <input type="date" name="tanggal_pinjam" required value="{{ old('tanggal_pinjam', $editTransaksi?->tanggal_pinjam?->toDateString() ?? now()->toDateString()) }}">
                    <div>
                        <button class="bg-indigo-600 text-white px-3 py-2 rounded">{{ $editTransaksi ? 'Simpan' : 'Pinjam' }}</button>
                        @if ($editTransaksi) <a href="{{ route('dashboard') }}" class="text-xs underline ml-1">Batal</a> @endif
                    </div>
                </form>

                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100"><tr>
                        <th class="p-2">Peminjam</th><th class="p-2">Alat</th><th class="p-2">Jumlah</th>
                        <th class="p-2">Pinjam</th><th class="p-2">Kembali</th><th class="p-2">Status</th><th class="p-2">Aksi</th>
                    </tr></thead>
                    <tbody>
                    @foreach ($transaksi as $t)
                        <tr class="border-t">
                            <td class="p-2">{{ $t->user->name }}</td>
                            <td class="p-2">{{ $t->peralatan->nama_alat }}</td>
                            <td class="p-2">{{ $t->jumlah }}</td>
                            <td class="p-2">{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                            <td class="p-2">{{ $t->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                            <td class="p-2">{{ $t->status }}</td>
                            <td class="p-2 flex gap-2">
                                @can('update', $t)
                                    @if ($t->status === 'dipinjam')
                                        <a href="{{ route('dashboard', ['editTransaksi' => $t->id]) }}">Edit</a>
                                    @endif
                                @endcan
                                @can('delete', $t)
                                    <form method="POST" action="{{ route('transaksi.destroy', $t) }}">
                                        @csrf @method('DELETE')
                                        <button class="bg-red-600">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
