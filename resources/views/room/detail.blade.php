@extends('layout')
@section('title', $kamar->tipe_kamar . ' - ')

@section('content')
<a href="/" class="nav-link-custom d-inline-block mb-3">&larr; Kembali ke daftar kamar</a>

<div class="row g-4">
    <div class="col-md-6">
        @if (!empty($kamar->foto))
            <img src="{{ asset('storage/' . $kamar->foto) }}" class="w-100 rounded-4" style="height:360px;object-fit:cover" alt="{{ $kamar->tipe_kamar }}">
        @else
            <div class="w-100 rounded-4 d-flex align-items-center justify-content-center text-muted" style="height:360px;background:#E5E7EB">Belum ada foto</div>
        @endif
    </div>
    <div class="col-md-6">
        <span class="badge-soft">{{ $kamar->status }}</span>
        <h2 class="font-display fw-semibold mt-2">{{ $kamar->tipe_kamar }}</h2>
        <p class="text-muted">Kamar {{ $kamar->nomor_kamar }}</p>
        <p class="fs-3 fw-bold text-accent">Rp{{ number_format($kamar->harga, 0, ',', '.') }}
            <small class="fs-6 fw-normal text-muted">/ malam</small></p>

        @if (!empty($kamar->deskripsi))
            <p class="mt-3">{{ $kamar->deskripsi }}</p>
        @endif

        @if (!empty($kamar->fasilitas))
            <h6 class="fw-bold mt-4 mb-2">Fasilitas</h6>
            <div class="d-flex flex-wrap gap-2">
                @foreach (explode(',', $kamar->fasilitas) as $f)
                    <span class="badge-soft">{{ trim($f) }}</span>
                @endforeach
            </div>
        @endif

        <div class="mt-4">
            @auth
                @if (auth()->user()->role === 'tamu')
                    <a href="/booking/{{ $kamar->id_kamar }}" class="btn btn-accent btn-lg px-4">Booking sekarang</a>
                @endif
            @else
                <a href="/login" class="btn btn-accent btn-lg px-4">Masuk untuk booking</a>
            @endauth
        </div>
    </div>
</div>
@endsection
