<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    private function getData()
    {
        return [
            'totalBuku' => DB::table('bukus')->count(),
            'totalAnggota' => DB::table('anggotas')->count(),
            'totalPeminjaman' => DB::table('peminjamen')->count(),
            'totalPengembalian' => DB::table('pengembalians')->count(),
            'totalDenda' => DB::table('pengembalians')->sum('denda'),
        ];
    }

    public function index()
    {
        $data = $this->getData();

        return view('laporan.index', $data);
    }

    public function pdf()
    {
        $data = $this->getData();
        $data['tanggalCetak'] = now()->translatedFormat('d F Y');
        $data['waktuCetak'] = now()->format('H:i');

        $pdf = Pdf::loadView('laporan.pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-perpustakaan-' . now()->format('Ymd') . '.pdf');
    }
}