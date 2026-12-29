<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $nama = [
            'Aditya Pratama',
            'Nadia Putri',
            'Rizky Ramadhan',
            'Salsabila Aulia',
            'Fajar Nugraha',
            'Dinda Maharani',
            'Rafi Alfarizi',
            'Putri Amelia',
            'Bagas Saputra',
            'Nabila Zahra',
            'Dimas Kurniawan',
            'Alya Safitri',
            'Farhan Akbar',
            'Citra Lestari',
            'Ilham Maulana',
            'Syifa Rahmawati',
            'Reza Firmansyah',
            'Anisa Permata',
            'Galih Prakoso',
            'Intan Puspita',
        ];

        foreach ($nama as $index => $namaAnggota) {
            $nomor = $index + 1;

            Anggota::updateOrCreate(
                ['kode_anggota' => 'AG' . str_pad($nomor, 3, '0', STR_PAD_LEFT)],
                [
                    'nama' => $namaAnggota,
                    'email' => 'anggota' . $nomor . '@example.com',
                    'no_hp' => '0812345678' . str_pad($nomor, 2, '0', STR_PAD_LEFT),
                    'alamat' => 'Alamat contoh nomor ' . $nomor . ', Kota Tegal',
                    'tanggal_daftar' => now()->subDays($nomor)->toDateString(),
                ]
            );
        }
    }
}
