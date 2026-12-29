<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perpustakaan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #513D32;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #A7836B;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        h1 {
            font-size: 22px;
            margin-bottom: 5px;
        }
        .subtitle {
            color: #806B5D;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #D8C9BB;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #EDE2D5;
        }
        .footer {
            margin-top: 35px;
            text-align: right;
            font-size: 11px;
        }
        .signature {
            margin-top: 65px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RUANG BACA</h1>
        <div class="subtitle">LAPORAN SISTEM INFORMASI PERPUSTAKAAN</div>
    </div>

    <h3>Ringkasan Data Perpustakaan</h3>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Total Buku</td>
                <td>{{ number_format($totalBuku, 0, ',', '.') }} buku</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Total Anggota</td>
                <td>{{ number_format($totalAnggota, 0, ',', '.') }} anggota</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Total Peminjaman</td>
                <td>{{ number_format($totalPeminjaman, 0, ',', '.') }} transaksi</td>
            </tr>
            <tr>
                <td>4</td>
                <td>Total Pengembalian</td>
                <td>{{ number_format($totalPengembalian, 0, ',', '.') }} transaksi</td>
            </tr>
            <tr>
                <td>5</td>
                <td>Total Denda</td>
                <td>Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ $tanggalCetak }} pukul {{ $waktuCetak }} WIB

        <div class="signature">
            Mengetahui,<br>
            Pengelola Perpustakaan
            <br><br><br><br>
            (........................................)
        </div>
    </div>
</body>
</html>