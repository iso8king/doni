<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Ringkasan Villa</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #333; font-size: 14px; }
        /* Desain Kop Surat */
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h1 { margin: 0; font-size: 24px; letter-spacing: 2px; }
        .kop-surat h2 { margin: 0; font-size: 18px; font-weight: normal; }
        .kop-surat p { margin: 5px 0 0; font-size: 12px; }
        
        .judul-laporan { text-align: center; margin-bottom: 30px; }
        .judul-laporan h3 { margin: 0; font-size: 18px; text-decoration: underline; }
        
        /* Desain Tabel */
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        
        /* Tanda Tangan */
        .ttd { width: 100%; margin-top: 50px; }
        .ttd td { border: none; text-align: center; }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <div class="kop-surat">
        <h1>ASTON SAWARNA Villa</h1>
        <h2>Jl. Jend. Sudirman No. 123, Lebak Banten</h2>
        <p>Telp: (+62) 8817449240  | Email: info@sawarnaaston.com | Website: www.sawarnaaston.com</p>
    </div>

    <div class="judul-laporan">
        <h3>LAPORAN RINGKASAN Villa</h3>
        <p>Dicetak pada: {{ date('d F Y') }}</p>
    </div>

    {{-- TABEL DATA --}}
    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th>Keterangan</th>
                <th width="25%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">1</td>
                <td>Total Kamar Terdaftar</td>
                <td style="text-align: center;">{{ $totalKamar }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">2</td>
                <td>Total Pelanggan Terdaftar</td>
                <td style="text-align: center;">{{ $totalPelanggan }}</td>
            </tr>
            <tr>
                <td style="text-align: center;">3</td>
                <td>Total Reservasi</td>
                <td style="text-align: center;">{{ $totalReservasi }}</td>
            </tr>
        </tbody>
    </table>

    {{-- TANDA TANGAN --}}
    <table class="ttd">
        <tr>
            <td width="60%"></td>
            <td>
                Lebak, {{ date('d F Y') }}<br>
                Manajer Operasional,<br><br><br><br>
                <strong>( ____________________ )</strong>
            </td>
        </tr>
    </table>

</body>
</html> 