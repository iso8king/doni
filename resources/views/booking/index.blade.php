@extends('layout')
@section('title', 'Booking Saya - Aston Sawarna')

@section('content')
<h3 class="fw-bold mb-3">Booking saya</h3>

@if (session('success')) 
    <div class="alert alert-success">{{ session('success') }}</div> 
@endif

@forelse ($bookings as $b)
    @php 
        // 1. Array Warna
        $warna = [
            'aktif'=>'success',
            'menunggu_bayar'=>'warning',
            'menunggu_konfirmasi'=>'info', 
            'batal'=>'secondary',
            'ditolak'=>'danger',
            'selesai'=>'dark' 
        ]; 

        // 2. Logika Otomatis Selesai (Ditaruh di dalam loop agar $b terbaca)
        $statusTampil = $b->status;
        if ($b->status === 'aktif' && $b->checkout < today()->toDateString()) {
            $statusTampil = 'selesai';
        }
    @endphp

    {{-- Card --}}
    <div class="card card-flat shadow-sm mb-3" style="cursor: pointer; transition: 0.2s;" onmouseover="this.style.transform='scale(1.01)'" onmouseout="this.style.transform='scale(1)'" data-bs-toggle="modal" data-bs-target="#modalBooking{{ $b->id_reservasi }}">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-bold mb-1">{{ $b->tipe_kamar }} &middot; Kamar {{ $b->nomor_kamar }}</h5>
                <div class="text-muted">{{ date('d/m/Y', strtotime($b->checkin)) }} - {{ date('d/m/Y', strtotime($b->checkout)) }}</div>
                <div class="fw-bold mt-1">Rp{{ number_format($b->total ?? 0, 0, ',', '.') }}</div>
            </div>
            
            <div class="text-end">
                {{-- Gunakan $statusTampil untuk Badge --}}
                <span class="badge text-bg-{{ $warna[$statusTampil] ?? 'secondary' }} mb-2 d-inline-block">
                    {{ str_replace('_',' ',$statusTampil) }}
                </span>
                <div class="text-muted small">ID: INV-{{ str_pad($b->id_reservasi, 4, '0', STR_PAD_LEFT) }}</div>

                <div class="mt-2" onclick="event.stopPropagation();"> 
                    {{-- Gunakan $statusTampil untuk kondisi tombol --}}
                    @if ($statusTampil === 'menunggu_bayar')
                        <a href="/booking/{{ $b->id_reservasi }}/bayar" class="btn btn-accent btn-sm">Upload Bukti</a>
                    @endif

                    @if (in_array($statusTampil, ['aktif', 'menunggu_bayar', 'menunggu_konfirmasi']) && $b->checkin > today()->toDateString())
                        <form method="POST" action="/booking/{{ $b->id_reservasi }}/batal" class="d-inline" onsubmit="return confirm('Batalkan booking ini?')">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm">Batalkan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL POP-UP DETAIL TRANSAKSI TAMU --}}
    <div class="modal fade" id="modalBooking{{ $b->id_reservasi }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Detail Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        {{-- Kiri: Tabel Info --}}
                        <div class="col-md-6 mb-3 mb-md-0">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th class="text-muted w-50">ID Transaksi</th>
                                    <td class="fw-bold">INV-{{ str_pad($b->id_reservasi, 4, '0', STR_PAD_LEFT) }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Kamar</th>
                                    <td>{{ $b->tipe_kamar }} ({{ $b->nomor_kamar }})</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Check-in</th>
                                    <td>{{ date('d F Y', strtotime($b->checkin)) }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Check-out</th>
                                    <td>{{ date('d F Y', strtotime($b->checkout)) }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Total Bayar</th>
                                    <td class="fw-bold text-success">Rp{{ number_format($b->total ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Status</th>
                                    <td>
                                        {{-- Gunakan $statusTampil --}}
                                        <span class="badge text-bg-{{ $warna[$statusTampil] ?? 'secondary' }}">
                                            {{ strtoupper(str_replace('_',' ',$statusTampil)) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            {{-- Gunakan $statusTampil untuk Alert Box --}}
                            @if ($statusTampil === 'menunggu_konfirmasi')
                                <div class="alert alert-info mt-3 mb-0 py-2 small">
                                    Bukti transfer sedang dicek oleh Admin. Mohon tunggu.
                                </div>
                            @elseif ($statusTampil === 'aktif')
                                <div class="alert alert-success mt-3 mb-0 py-2 small">
                                    Pembayaran Lunas. Tunjukkan ID Transaksi ini saat Check-in.
                                </div>
                            @elseif ($statusTampil === 'selesai')
                                <div class="alert alert-secondary mt-3 mb-0 py-2 small">
                                    Terima kasih telah menginap di Aston Sawarna!
                                </div>
                            @endif
                        </div>

                        {{-- Kanan: Gambar Bukti --}}
                        <div class="col-md-6 border-start-md text-center">
                            <h6 class="fw-bold mb-2">Bukti Pembayaran</h6>
                            @if (!empty($b->bukti_bayar))
                                <a href="{{ asset('storage/' . $b->bukti_bayar) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $b->bukti_bayar) }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-sm" style="max-height: 250px; object-fit: contain;">
                                </a>
                                <div class="small text-muted mt-2">Klik gambar untuk memperbesar</div>
                            @else
                                <div class="alert alert-warning py-2 mb-0 mt-3 small">
                                    Anda belum mengunggah bukti transfer.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-5">
        <h5 class="text-muted mb-3">Belum ada booking nih.</h5>
        <a href="/" class="btn btn-accent">Cari kamar dulu, yuk!</a>
    </div>
@endforelse
@endsection