<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // <-- Tambahan biar editor nggak kuning

class LaporanController extends Controller
{
    public function index()
    {
        $totalKamar = DB::table('kamar')->count();
        $totalPelanggan = DB::table('pelanggan')->count();
        $totalReservasi = DB::table('reservasi')->count();

        return view('laporan.index', compact('totalKamar', 'totalPelanggan', 'totalReservasi'));
    }

    public function exportPdf()
    {
        $totalKamar = DB::table('kamar')->count();
        $totalPelanggan = DB::table('pelanggan')->count();
        $totalReservasi = DB::table('reservasi')->count();

        // Panggil pakai Pdf, bukan \Barryvdh\...
        $pdf = Pdf::loadView('laporan.pdf', compact('totalKamar', 'totalPelanggan', 'totalReservasi'));
        
        return $pdf->download('Laporan_AstonSawarana_' . date('Ymd') . '.pdf');
    }

    public function exportExcel()
    {
        $totalKamar = DB::table('kamar')->count();
        $totalPelanggan = DB::table('pelanggan')->count();
        $totalReservasi = DB::table('reservasi')->count();

        $filename = "Laporan_AstonSawarna_" . date('Ymd') . ".csv";
        $handle = fopen($filename, 'w+');
        
        fputcsv($handle, ['No', 'Keterangan', 'Jumlah']);
        fputcsv($handle, [1, 'Total Kamar Terdaftar', $totalKamar]);
        fputcsv($handle, [2, 'Total Pelanggan Terdaftar', $totalPelanggan]);
        fputcsv($handle, [3, 'Total Reservasi', $totalReservasi]);
        
        fclose($handle);
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->download($filename, $filename, $headers)->deleteFileAfterSend(true);
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:150',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string',
        ]);

        return redirect('/laporan')->with('success', 'Laporan "' . $request->judul . '" berhasil diproses.');
    }
}