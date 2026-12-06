@extends('layout')
@section('title', 'Reservasi - Aston Sawarna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Reservasi</h3>
    <a href="/reservasi/create" class="btn btn-accent">+ Reservasi Manual</a>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

{{-- BAGIAN 1: TABEL --}}
<div class="card card-flat shadow-sm mb-4">
    <div class="table-responsive">
        <table class="table table-borderless mb-0 align-middle">
            <thead><tr class="text-muted small">
                <th class="ps-4">Pelanggan</th><th>Kamar</th><th>Check-in</th><th>Check-out</th>
                <th>Total</th><th>Status</th><th>Bukti</th><th class="text-end pe-4">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse ($reservasis as $r)
                    @php 
                        // 1. Tambah warna 'selesai'
                        $warna = [
                            'aktif'=>'success',
                            'menunggu_bayar'=>'warning',
                            'menunggu_konfirmasi'=>'info', 
                            'batal'=>'secondary',
                            'ditolak'=>'danger',
                            'selesai'=>'dark'
                        ]; 

                        // 2. Logika Otomatis Selesai
                        $statusTampil = $r->status;
                        if ($r->status === 'aktif' && $r->checkout < today()->toDateString()) {
                            $statusTampil = 'selesai';
                        }
                    @endphp

                    {{-- Baris Tabel: Bisa diklik buat buka Modal --}}
                    <tr style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalReservasi{{ $r->id_reservasi }}">
                        <td class="ps-4 fw-semibold">{{ $r->nama_pelanggan }}</td>
                        <td>{{ $r->tipe_kamar }} ({{ $r->nomor_kamar }})</td>
                        <td>{{ date('d/m/Y', strtotime($r->checkin)) }}</td>
                        <td>{{ date('d/m/Y', strtotime($r->checkout)) }}</td>
                        <td>Rp{{ number_format($r->total ?? 0, 0, ',', '.') }}</td>
                        <td>
                            {{-- Pakai $statusTampil --}}
                            <span class="badge text-bg-{{ $warna[$statusTampil] ?? 'secondary' }}">
                                {{ str_replace('_',' ',$statusTampil) }}
                            </span>
                        </td>
                        <td>
                            @if (!empty($r->bukti_bayar))
                                <span class="badge text-bg-primary">Ada</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end pe-4" onclick="event.stopPropagation();">
                            {{-- Pakai $statusTampil untuk tombol aksi --}}
                            @if (in_array($statusTampil, ['menunggu_bayar', 'menunggu_konfirmasi']))
                                <form method="POST" action="/reservasi/{{ $r->id_reservasi }}/konfirmasi" class="d-inline">
                                    @csrf
                                    <button class="btn btn-accent btn-sm" onclick="return confirm('Yakin pembayaran sudah valid?')">Konfirmasi</button>
                                </form>
                                <form method="POST" action="/reservasi/{{ $r->id_reservasi }}/tolak" class="d-inline" onsubmit="return confirm('Tolak reservasi ini?')">
                                    @csrf
                                    <button class="btn btn-outline-danger btn-sm">Tolak</button>
                                </form>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- BAGIAN 2: MODAL (Ditaruh di luar tabel, pake @foreach terpisah) --}}
@foreach ($reservasis as $r)
    @php 
        $idTrx = 'INV-' . str_pad($r->id_reservasi, 4, '0', STR_PAD_LEFT);
        $warna = [
            'aktif'=>'success',
            'menunggu_bayar'=>'warning',
            'menunggu_konfirmasi'=>'info', 
            'batal'=>'secondary',
            'ditolak'=>'danger',
            'selesai'=>'dark' // Tambah warna selesai
        ]; 

        // Logika Otomatis Selesai untuk Modal
        $statusTampil = $r->status;
        if ($r->status === 'aktif' && $r->checkout < today()->toDateString()) {
            $statusTampil = 'selesai';
        }
    @endphp
    <div class="modal fade" id="modalReservasi{{ $r->id_reservasi }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Detail Reservasi <span class="text-accent">{{ $idTrx }}</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        {{-- Kolom Kiri: Teks --}}
                        <div class="col-md-6 mb-3 mb-md-0">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th class="text-muted w-50">ID Transaksi</th>
                                    <td class="fw-bold">{{ $idTrx }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Pelanggan</th>
                                    <td>{{ $r->nama_pelanggan }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Kamar</th>
                                    <td>{{ $r->tipe_kamar }} ({{ $r->nomor_kamar }})</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Check-in</th>
                                    <td>{{ date('d F Y', strtotime($r->checkin)) }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Check-out</th>
                                    <td>{{ date('d F Y', strtotime($r->checkout)) }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Total Tagihan</th>
                                    <td class="fw-bold text-success">Rp{{ number_format($r->total ?? 0, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Status</th>
                                    <td>
                                        {{-- Pakai $statusTampil --}}
                                        <span class="badge text-bg-{{ $warna[$statusTampil] ?? 'secondary' }}">
                                            {{ strtoupper(str_replace('_',' ',$statusTampil)) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                        {{-- Kolom Kanan: Bukti Gambar --}}
                        <div class="col-md-6 text-center">
                            <h6 class="fw-bold mb-2">Bukti Pembayaran</h6>
                            @if ($r->bukti_bayar)
                                <a href="{{ asset('storage/' . $r->bukti_bayar) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $r->bukti_bayar) }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-sm" style="max-height: 250px; object-fit: contain;">
                                </a>
                                <div class="small text-muted mt-2">Klik gambar untuk memperbesar</div>
                            @else
                                <div class="alert alert-warning py-2 mb-0 mt-3">
                                    Pelanggan belum mengunggah bukti transfer.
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
@endforeach
@endsection