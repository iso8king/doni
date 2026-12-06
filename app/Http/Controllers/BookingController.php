<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = DB::table('reservasi')
            ->join('pelanggan', 'reservasi.id_pelanggan', '=', 'pelanggan.id_pelanggan')
            ->join('kamar', 'reservasi.id_kamar', '=', 'kamar.id_kamar')
            ->where('pelanggan.user_id', auth()->id())
            ->select('reservasi.*', 'kamar.nomor_kamar', 'kamar.tipe_kamar')
            ->orderByDesc('reservasi.id_reservasi')
            ->get();

        return view('booking.index', compact('bookings'));
    }

    public function create(int $id)
    {
        $kamar = DB::table('kamar')->where('id_kamar', $id)->first() ?? abort(404);
        $pelanggan = DB::table('pelanggan')->where('user_id', auth()->id())->first();
        $terisi = DB::table('reservasi')
            ->where('id_kamar', $id)
            ->whereIn('status', ['aktif', 'menunggu_bayar'])
            ->where('checkout', '>', today()->toDateString())
            ->orderBy('checkin')
            ->get();

        return view('booking.create', compact('kamar', 'pelanggan', 'terisi'));
    }

    public function store(Request $request, int $id)
    {
        $data = $request->validate([
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'checkin' => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin',
        ]);

        $idReservasi = DB::transaction(function () use ($data, $id) {
            $kamar = DB::table('kamar')->where('id_kamar', $id)->lockForUpdate()->first() ?? abort(404);

            if (self::bentrok($id, $data['checkin'], $data['checkout'])) {
                return null;
            }

            DB::table('pelanggan')->updateOrInsert(
                ['user_id' => auth()->id()],
                ['nama' => auth()->user()->name, 'telepon' => $data['telepon'], 'alamat' => $data['alamat']]
            );

            $malam = Carbon::parse($data['checkin'])->diffInDays(Carbon::parse($data['checkout']));

            return DB::table('reservasi')->insertGetId([
                'id_pelanggan' => DB::table('pelanggan')->where('user_id', auth()->id())->value('id_pelanggan'),
                'id_kamar' => $id,
                'checkin' => $data['checkin'],
                'checkout' => $data['checkout'],
                'total' => $malam * $kamar->harga,
                'status' => 'menunggu_bayar',
            ]);
        });

        if (! $idReservasi) {
            return back()->withInput()->withErrors(['checkin' => 'Yah, kamar ini sudah dipesan di tanggal tersebut. Coba tanggal lain, ya.']);
        }

        return redirect("/booking/{$idReservasi}/bayar")->with('success', 'Booking dibuat! Lanjutkan dengan upload bukti transfer.');
    }

    public function bayarForm(int $id)
    {
        $booking = $this->milikSaya($id);
        abort_if(! $booking || $booking->status !== 'menunggu_bayar', 404);

        return view('booking.bayar', compact('booking'));
    }

        public function uploadBukti(Request $request, int $id)
    {
        $booking = $this->milikSaya($id);
        abort_if(! $booking || $booking->status !== 'menunggu_bayar', 404);

        $request->validate(['bukti' => 'required|image|max:2048']);

        $path = $request->file('bukti')->store('bukti', 'public');
        
        // Tambahkan update status di sini
        DB::table('reservasi')->where('id_reservasi', $id)->update([
            'bukti_bayar' => $path,
            'status' => 'menunggu_konfirmasi' // <-- TAMBAHKAN BARIS INI
        ]);

        return redirect('/booking')->with('success', 'Bukti transfer terkirim, menunggu konfirmasi admin.');
    }

    public function cancel(int $id)
    {
        $booking = $this->milikSaya($id);
        $boleh = $booking && in_array($booking->status, ['aktif', 'menunggu_bayar']) && $booking->checkin > today()->toDateString();

        abort_if(! $boleh, 403);

        DB::table('reservasi')->where('id_reservasi', $id)->update(['status' => 'batal']);

        return back()->with('success', 'Booking sudah dibatalkan.');
    }

    private function milikSaya(int $id)
    {
        $idPelanggan = DB::table('pelanggan')->where('user_id', auth()->id())->value('id_pelanggan');

        return DB::table('reservasi')->where('id_reservasi', $id)->where('id_pelanggan', $idPelanggan ?? 0)->first();
    }

    // Dua rentang bentrok jika masing-masing mulai sebelum yang lain selesai.
    // Status menunggu_bayar ikut diblok supaya kamar tidak double-booked saat menunggu konfirmasi.
    public static function bentrok(int $idKamar, string $checkin, string $checkout): bool
    {
        return DB::table('reservasi')
            ->where('id_kamar', $idKamar)
            ->whereIn('status', ['aktif', 'menunggu_bayar'])
            ->where('checkin', '<', $checkout)
            ->where('checkout', '>', $checkin)
            ->exists();
    }

    
}
