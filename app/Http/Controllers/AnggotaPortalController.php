<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AnggotaPortalController extends Controller
{
    private function dataAnggota()
    {
        $anggota = DB::table('anggotas')
            ->where('email', auth()->user()->email)
            ->first();

        abort_if(!$anggota, 403,
            'Data anggota belum terhubung dengan akun ini. Hubungi Admin untuk menyamakan email akun dan email anggota.'
        );

        return $anggota;
    }

    // Katalog buku dan pencarian
    public function katalog(Request $request)
    {
        $cari = $request->query('cari');

        $bukus = DB::table('bukus')
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                      ->orWhere('penulis', 'like', "%{$cari}%")
                      ->orWhere('kategori', 'like', "%{$cari}%");
                });
            })
            ->orderBy('judul')
            ->paginate(12)
            ->withQueryString();

        return view('anggota-portal.katalog', compact('bukus', 'cari'));
    }

    // Form pengajuan
    public function formAjukan($id)
    {
        $anggota = $this->dataAnggota();

        $buku = DB::table('bukus')
            ->where('id', $id)
            ->first();

        abort_if(!$buku, 404);

        return view('anggota-portal.ajukan', compact('anggota', 'buku'));
    }

    // Simpan pengajuan peminjaman
    public function ajukan(Request $request, $id)
    {
        $anggota = $this->dataAnggota();

        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
            'tanggal_jatuh_tempo' => 'required|date|after:today',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated, $anggota, $id) {
            $buku = DB::table('bukus')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$buku) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Buku tidak ditemukan.',
                ]);
            }

            if ($buku->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok buku tidak mencukupi.',
                ]);
            }

            $peminjamanId = DB::table('peminjamen')->insertGetId([
                'anggota_id' => $anggota->id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'status' => 'dipinjam',
                'keterangan' => $validated['keterangan'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('detail_peminjamans')->insert([
                'peminjaman_id' => $peminjamanId,
                'buku_id' => $buku->id,
                'jumlah' => $validated['jumlah'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('bukus')
                ->where('id', $buku->id)
                ->decrement('stok', $validated['jumlah']);
        });

        return redirect()->route('anggota.portal.riwayat')
            ->with('success', 'Pengajuan peminjaman berhasil dicatat!');
    }

    // Riwayat milik anggota yang sedang login
    public function riwayat()
    {
        $anggota = $this->dataAnggota();

        $peminjamans = DB::table('peminjamen as p')
            ->leftJoin('detail_peminjamans as d', 'p.id', '=', 'd.peminjaman_id')
            ->leftJoin('bukus as b', 'd.buku_id', '=', 'b.id')
            ->where('p.anggota_id', $anggota->id)
            ->select(
                'p.id',
                'p.tanggal_pinjam',
                'p.tanggal_jatuh_tempo',
                'p.status',
                'p.keterangan',
                'b.judul',
                'd.jumlah'
            )
            ->latest('p.created_at')
            ->paginate(10);

        return view('anggota-portal.riwayat', compact('peminjamans'));
    }
}
