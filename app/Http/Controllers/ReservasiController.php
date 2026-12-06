<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasis = DB::table('reservasi')
            ->join('pelanggan', 'reservasi.id_pelanggan', '=', 'pelanggan.id_pelanggan')
            ->join('kamar', 'reservasi.id_kamar', '=', 'kamar.id_kamar')
            ->select(
                'reservasi.*',
                'pelanggan.nama as nama_pelanggan',
                'kamar.nomor_kamar',
                'kamar.tipe_kamar'
            )
            ->orderByDesc('reservasi.id_reservasi')
            ->get();

        return view('reservasi.index', compact('reservasis'));
    }

    public function create()
    {
        $pelanggans = DB::table('pelanggan')->orderBy('nama')->get();
        $kamars = DB::table('kamar')->orderBy('id_kamar')->get();

        return view('reservasi.create', compact('pelanggans', 'kamars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|integer|exists:pelanggan,id_pelanggan',
            'id_kamar' => 'required|integer|exists:kamar,id_kamar',
            'checkin' => 'required|date',
            'checkout' => 'required|date|after:checkin',
        ]);

        if (BookingController::bentrok((int) $request->id_kamar, $request->checkin, $request->checkout)) {
            return back()->withInput()->withErrors(['checkin' => 'Jadwal kamar bentrok dengan reservasi lain.']);
        }

        $kamar = DB::table('kamar')->where('id_kamar', $request->id_kamar)->first();
        $malam = \Carbon\Carbon::parse($request->checkin)->diffInDays(\Carbon\Carbon::parse($request->checkout));

        // Dibuat langsung oleh admin/resepsionis (misal tamu walk-in), jadi langsung aktif
        DB::table('reservasi')->insert([
            'id_pelanggan' => $request->id_pelanggan,
            'id_kamar' => $request->id_kamar,
            'checkin' => $request->checkin,
            'checkout' => $request->checkout,
            'total' => $malam * $kamar->harga,
            'status' => 'aktif',
        ]);

        return redirect('/reservasi')->with('success', 'Data reservasi berhasil ditambahkan.');
    }

        public function confirm($id)
    {
        // Cek dulu datanya ada atau nggak
        $reservasi = DB::table('reservasi')->where('id_reservasi', $id)->first();
        abort_if(!$reservasi, 404);

        // Ubah status jadi 'aktif' (atau 'lunas' tergantung sistem lu)
        DB::table('reservasi')->where('id_reservasi', $id)->update([
            'status' => 'aktif' 
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi! Kamar sudah dipesan.');
    }

    public function reject(int $id)
    {
        DB::table('reservasi')->where('id_reservasi', $id)->where('status', 'menunggu_bayar')
            ->update(['status' => 'ditolak']);

        return back()->with('success', 'Reservasi ditolak, kamar dibebaskan kembali.');
    }
}
