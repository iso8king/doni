@extends('layout')

@section('title', 'Laporan Ringkasan - Aston Sawarna')

@section('content')
<div class="container py-5">
    
    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h1 class="font-display fw-semibold mb-1">Laporan Ringkasan Villa</h1>
            <p class="text-muted mb-0">Rekapitulasi data kamar, pelanggan, dan reservasi.</p>
        </div>
        
        {{-- Tombol Aksi --}}
        <div class="d-flex gap-2">
            <a href="/laporan/excel" class="btn btn-outline-success fw-semibold" style="border-radius: 8px;">
                📊 Export Excel
            </a>
            <a href="/laporan/pdf" class="btn btn-danger fw-semibold" style="background-color: #7b2334; border-color: #7b2334; border-radius: 8px;">
                📄 Download PDF
            </a>
        </div>
    </div>

    {{-- Card Ringkasan --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 5px solid #7b2334 !important;">
                <div class="card-body p-4">
                    <p class="text-muted fw-semibold mb-2" style="font-size: 0.8rem; letter-spacing: 0.5px;">TOTAL KAMAR</p>
                    <h2 class="fw-bold mb-0" style="color: #7b2334;">{{ $totalKamar }}</h2> 
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 5px solid #7b2334 !important;">
                <div class="card-body p-4">
                    <p class="text-muted fw-semibold mb-2" style="font-size: 0.8rem; letter-spacing: 0.5px;">TOTAL PELANGGAN</p>
                    <h2 class="fw-bold mb-0" style="color: #7b2334;">{{ $totalPelanggan }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 5px solid #7b2334 !important;">
                <div class="card-body p-4">
                    <p class="text-muted fw-semibold mb-2" style="font-size: 0.8rem; letter-spacing: 0.5px;">TOTAL RESERVASI</p>
                    <h2 class="fw-bold mb-0" style="color: #7b2334;">{{ $totalReservasi }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th scope="col" class="py-3 px-4 text-muted" style="font-size: 0.8rem; letter-spacing: 0.5px;">KETERANGAN</th>
                        <th scope="col" class="py-3 px-4 text-muted" style="font-size: 0.8rem; letter-spacing: 0.5px;">JUMLAH</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="py-3 px-4">Total Kamar Terdaftar</td>
                        <td class="py-3 px-4 fw-semibold">{{ $totalKamar }}</td> 
                    </tr>
                    <tr>
                        <td class="py-3 px-4">Total Pelanggan Terdaftar</td>
                        <td class="py-3 px-4 fw-semibold">{{ $totalPelanggan }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-4">Total Reservasi</td>
                        <td class="py-3 px-4 fw-semibold">{{ $totalReservasi }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection