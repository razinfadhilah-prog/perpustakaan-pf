<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = DB::table('peminjamen as p')
            ->join('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->leftJoin('detail_peminjamans as d', 'p.id', '=', 'd.peminjaman_id')
            ->leftJoin('bukus as b', 'd.buku_id', '=', 'b.id')
            ->select(
                'p.id',
                'p.tanggal_pinjam',
                'p.tanggal_jatuh_tempo',
                'p.status',
                'a.nama as nama_anggota',
                'b.judul as judul_buku',
                'd.jumlah'
            )
            ->latest('p.created_at')
            ->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $anggotas = DB::table('anggotas')->orderBy('nama')->get();
        $bukus = DB::table('bukus')->where('stok', '>', 0)->orderBy('judul')->get();

        return view('peminjaman.create', compact('anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id' => 'required|exists:bukus,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $buku = DB::table('bukus')
                ->where('id', $validated['buku_id'])
                ->lockForUpdate()
                ->first();

            if (!$buku || $buku->stok < $validated['jumlah']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Stok buku tidak mencukupi.',
                ]);
            }

            $peminjamanId = DB::table('peminjamen')->insertGetId([
                'anggota_id' => $validated['anggota_id'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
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

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function edit($id)
    {
        $peminjaman = DB::table('peminjamen as p')
            ->join('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->join('detail_peminjamans as d', 'p.id', '=', 'd.peminjaman_id')
            ->join('bukus as b', 'd.buku_id', '=', 'b.id')
            ->where('p.id', $id)
            ->select('p.*', 'd.buku_id', 'd.jumlah', 'a.nama as nama_anggota', 'b.judul')
            ->first();

        abort_if(!$peminjaman, 404);

        $anggotas = DB::table('anggotas')->orderBy('nama')->get();
        $bukus = DB::table('bukus')->orderBy('judul')->get();

        return view('peminjaman.edit', compact('peminjaman', 'anggotas', 'bukus'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id' => 'required|exists:bukus,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $id) {
            $peminjaman = DB::table('peminjamen')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$peminjaman, 404);

            if ($peminjaman->status !== 'dipinjam') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'buku_id' => 'Transaksi yang sudah dikembalikan tidak dapat diedit.',
                ]);
            }

            $detailLama = DB::table('detail_peminjamans')
                ->where('peminjaman_id', $id)
                ->first();

            if (!$detailLama) {
                throw new \Exception('Detail peminjaman tidak ditemukan.');
            }

            DB::table('bukus')
                ->where('id', $detailLama->buku_id)
                ->increment('stok', $detailLama->jumlah);

            $bukuBaru = DB::table('bukus')
                ->where('id', $validated['buku_id'])
                ->lockForUpdate()
                ->first();

            if (!$bukuBaru || $bukuBaru->stok < $validated['jumlah']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'jumlah' => 'Stok buku tidak mencukupi.',
                ]);
            }

            DB::table('bukus')
                ->where('id', $bukuBaru->id)
                ->decrement('stok', $validated['jumlah']);

            DB::table('peminjamen')->where('id', $id)->update([
                'anggota_id' => $validated['anggota_id'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'keterangan' => $validated['keterangan'] ?? null,
                'updated_at' => now(),
            ]);

            DB::table('detail_peminjamans')
                ->where('peminjaman_id', $id)
                ->update([
                    'buku_id' => $validated['buku_id'],
                    'jumlah' => $validated['jumlah'],
                    'updated_at' => now(),
                ]);
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $peminjaman = DB::table('peminjamen')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman) {
                return;
            }

            if ($peminjaman->status === 'dipinjam') {
                $detail = DB::table('detail_peminjamans')
                    ->where('peminjaman_id', $id)
                    ->first();

                if ($detail) {
                    DB::table('bukus')
                        ->where('id', $detail->buku_id)
                        ->increment('stok', $detail->jumlah);
                }
            }

            DB::table('peminjamen')->where('id', $id)->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dihapus!');
    }
}
