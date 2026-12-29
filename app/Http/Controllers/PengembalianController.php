<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    // Tarif bawaan Rp1.000 per hari keterlambatan untuk setiap buku.
    private const DENDA_PER_HARI = 1000;

    public function index()
    {
        $transaksi = DB::table('peminjamen as p')
            ->join('anggotas as a', 'p.anggota_id', '=', 'a.id')
            ->join('detail_peminjamans as d', 'p.id', '=', 'd.peminjaman_id')
            ->join('bukus as b', 'd.buku_id', '=', 'b.id')
            ->leftJoin('pengembalians as r', 'p.id', '=', 'r.peminjaman_id')
            ->select('p.id', 'p.tanggal_pinjam', 'p.tanggal_jatuh_tempo', 'p.status',
                'a.nama as nama_anggota', 'b.judul as judul_buku', 'd.jumlah',
                'r.tanggal_kembali', 'r.denda', 'r.kondisi_buku')
            ->orderByDesc('p.id')->paginate(12);

        return view('pengembalian.index', compact('transaksi'));
    }

    public function store(Request $request, $peminjaman)
    {
        $data = $request->validate([
            'tanggal_kembali' => ['required', 'date'],
            'kondisi_buku' => ['required', 'in:baik,rusak,hilang'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($peminjaman, $data) {
            $pinjam = DB::table('peminjamen')->where('id', $peminjaman)->lockForUpdate()->first();
            if (!$pinjam) throw ValidationException::withMessages(['peminjaman' => 'Transaksi tidak ditemukan.']);
            if ($pinjam->status !== 'dipinjam') throw ValidationException::withMessages(['peminjaman' => 'Transaksi ini sudah dikembalikan.']);

            $detail = DB::table('detail_peminjamans')->where('peminjaman_id', $peminjaman)->first();
            if (!$detail) throw ValidationException::withMessages(['peminjaman' => 'Detail buku tidak ditemukan.']);

            $kembali = Carbon::parse($data['tanggal_kembali'])->startOfDay();
            $pinjamTanggal = Carbon::parse($pinjam->tanggal_pinjam)->startOfDay();
            $tempo = Carbon::parse($pinjam->tanggal_jatuh_tempo)->startOfDay();
            if ($kembali->lt($pinjamTanggal)) {
                throw ValidationException::withMessages(['tanggal_kembali' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.']);
            }

            $hariTerlambat = max(0, (int) $tempo->diffInDays($kembali, false));
            $denda = $hariTerlambat * self::DENDA_PER_HARI * (int) $detail->jumlah;

            DB::table('pengembalians')->insert([
                'peminjaman_id' => $peminjaman, 'tanggal_kembali' => $data['tanggal_kembali'],
                'denda' => $denda, 'kondisi_buku' => $data['kondisi_buku'],
                'keterangan' => $data['keterangan'] ?? null, 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('peminjamen')->where('id', $peminjaman)->update(['status' => 'dikembalikan', 'updated_at' => now()]);
            if ($data['kondisi_buku'] !== 'hilang') {
                DB::table('bukus')->where('id', $detail->buku_id)->increment('stok', $detail->jumlah);
            }
        });

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil dicatat dan denda dihitung otomatis.');
    }
}
