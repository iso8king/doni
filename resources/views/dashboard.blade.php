@extends('layout')
@section('title', 'Dashboard - Aston Sawarna')

@section('content')
<h3 class="font-display fw-semibold mb-1">Dashboard {{ auth()->user()->role === 'admin' ? 'Admin' : 'Resepsionis' }}</h3>
<p class="text-muted mb-4">Halo, {{ auth()->user()->name }}. Berikut ringkasan hari ini.</p>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-flat shadow-sm"><div class="card-body">
            <div class="text-muted small">Kamar tersedia</div>
            <div class="fs-2 fw-bold">{{ $kamarTersedia }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card card-flat shadow-sm"><div class="card-body">
            <div class="text-muted small">Reservasi aktif</div>
            <div class="fs-2 fw-bold">{{ $reservasiAktif }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm" style="background:#FEF3C7"><div class="card-body">
            <div class="text-muted small">Menunggu konfirmasi bayar</div>
            <div class="fs-2 fw-bold">{{ $menungguBayar }}</div>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card card-flat shadow-sm"><div class="card-body">
            <div class="text-muted small">Check-in hari ini</div>
            <div class="fs-2 fw-bold">{{ $checkinHariIni }}</div>
        </div></div>
    </div>
</div>

<h5 class="fw-bold mb-3">Menu</h5>
<div class="row g-3">
    <div class="col-md-3">
        <a href="/reservasi" class="card card-flat shadow-sm text-decoration-none h-100">
            <div class="card-body"><div class="fw-bold text-accent">Reservasi</div><div class="text-muted small">Konfirmasi bayar & check-in</div></div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="/pelanggan" class="card card-flat shadow-sm text-decoration-none h-100">
            <div class="card-body"><div class="fw-bold text-accent">Pelanggan</div><div class="text-muted small">Data tamu terdaftar</div></div>
        </a>
    </div>
    @can('admin')
        <div class="col-md-3">
            <a href="/kamar" class="card card-flat shadow-sm text-decoration-none h-100">
                <div class="card-body"><div class="fw-bold text-accent">Kamar</div><div class="text-muted small">Kelola data & foto kamar</div></div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="/laporan" class="card card-flat shadow-sm text-decoration-none h-100">
                <div class="card-body"><div class="fw-bold text-accent">Laporan</div><div class="text-muted small">Ringkasan operasional</div></div>
            </a>
        </div>
    @endcan
</div>
@endsection
