<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $bukus = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Novel', 10, 'A1'],
            ['Bumi', 'Tere Liye', 'Gramedia', 2014, 'Fantasi', 8, 'A2'],
            ['Bulan', 'Tere Liye', 'Gramedia', 2015, 'Fantasi', 7, 'A2'],
            ['Hujan', 'Tere Liye', 'Gramedia', 2016, 'Romance', 9, 'A3'],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 'Novel', 6, 'A1'],
            ['Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Gramedia', 1982, 'Sastra', 5, 'B1'],
            ['Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009, 'Romance', 8, 'A3'],
            ['Dilan 1990', 'Pidi Baiq', 'Pastel Books', 2014, 'Romance', 10, 'A3'],
            ['Pulang', 'Tere Liye', 'Republika', 2015, 'Novel', 7, 'A1'],
            ['Rindu', 'Tere Liye', 'Republika', 2014, 'Novel', 6, 'A1'],
            ['Atomic Habits', 'James Clear', 'Gramedia', 2019, 'Pengembangan Diri', 8, 'C1'],
            ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 'Filsafat', 6, 'C2'],
            ['Sebuah Seni untuk Bersikap Bodo Amat', 'Mark Manson', 'Gramedia', 2018, 'Pengembangan Diri', 5, 'C1'],
            ['Rich Dad Poor Dad', 'Robert Kiyosaki', 'Gramedia', 2001, 'Bisnis', 7, 'C3'],
            ['The Psychology of Money', 'Morgan Housel', 'Bentang Pustaka', 2021, 'Keuangan', 8, 'C3'],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, 'Sastra', 5, 'B1'],
            ['Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia', 2002, 'Sastra', 4, 'B2'],
            ['Sapiens', 'Yuval Noah Harari', 'KPG', 2017, 'Sejarah', 6, 'D1'],
            ['Laut Bercerita', 'Leila S. Chudori', 'KPG', 2017, 'Novel', 9, 'B2'],
            ['Pulang Pergi', 'Tere Liye', 'Sabak Grip', 2021, 'Novel', 5, 'A1'],
            ['Harry Potter dan Batu Bertuah', 'J.K. Rowling', 'Gramedia', 2000, 'Fantasi', 7, 'D2'],
            ['The Hobbit', 'J.R.R. Tolkien', 'Gramedia', 2013, 'Fantasi', 5, 'D2'],
            ['Dunia Sophie', 'Jostein Gaarder', 'Mizan', 1996, 'Filsafat', 4, 'C2'],
            ['Seporsi Mie Ayam Sebelum Mati', 'Brian Khrisna', 'Gramedia', 2024, 'Novel', 8, 'B2'],
            ['Nanti Kita Cerita tentang Hari Ini', 'Marchella FP', 'KPG', 2018, 'Inspirasi', 6, 'C1'],
            ['Sang Pemimpi', 'Andrea Hirata', 'Bentang Pustaka', 2006, 'Novel', 7, 'A1'],
            ['Ayah', 'Andrea Hirata', 'Bentang Pustaka', 2015, 'Novel', 5, 'A1'],
            ['Pride and Prejudice', 'Jane Austen', 'Gramedia', 1813, 'Klasik', 4, 'D3'],
            ['The Alchemist', 'Paulo Coelho', 'Gramedia', 1988, 'Fiksi', 6, 'D3'],
            ['Educated', 'Tara Westover', 'Random House', 2018, 'Memoar', 5, 'C4'],
        ];

        foreach ($bukus as $index => $buku) {
            Buku::updateOrCreate(
                ['kode_buku' => 'BK' . str_pad($index + 1, 3, '0', STR_PAD_LEFT)],
                [
                    'judul' => $buku[0],
                    'penulis' => $buku[1],
                    'penerbit' => $buku[2],
                    'tahun_terbit' => $buku[3],
                    'kategori' => $buku[4],
                    'stok' => $buku[5],
                    'lokasi_rak' => $buku[6],
                ]
            );
        }
    }
}
