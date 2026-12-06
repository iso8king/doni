@extends('layout')

@section('title', 'Aston Sawarna - Pesan Kamar')

@section('content')
@php
    // ===== HERO STANDALONE =====
    // Foto hero sekarang statis, nggak nyolok ke data kamar lagi.
    // Tinggal taruh / ganti file di: public/images/hero.jpg
    $heroPath = public_path('images/hotel.jpg');
    $heroAda  = file_exists($heroPath);
    $heroVer  = $heroAda ? filemtime($heroPath) : 1; // cache-buster: ganti file = browser auto ambil versi baru
@endphp

{{-- TAMBAHAN CSS UNTUK MENEMBUS CONTAINER LAYOUT --}}
<style>
    .hero-full-width {
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        max-width: 100vw;
    }
    /* Mencegah munculnya scrollbar horizontal di bawah */
    body {
        overflow-x: hidden;
    }
</style>

{{-- ================= HERO ================= --}}
<!-- Tambahkan class hero-full-width disini -->
<section class="hero-full-width position-relative d-flex align-items-end" style="height:82vh; min-height:520px; overflow:hidden;">
    @if ($heroAda)
        <img src="{{ asset('images/hotel.jpg') }}?v={{ $heroVer }}"
             class="position-absolute top-0 start-0 w-100 h-100"
             style="object-fit:cover" alt="Kamar Aston Sawarna">
    @else
        <div class="position-absolute top-0 start-0 w-100 h-100"
             style="background: linear-gradient(135deg, #4a4334 0%, var(--ink) 55%, #191710 100%)"></div>
    @endif

    {{-- gradasi biar teks tetap kebaca --}}
    <div class="position-absolute bottom-0 start-0 w-100"
         style="height:78%; background: linear-gradient(0deg, rgba(24,22,15,.92) 0%, rgba(24,22,15,.42) 55%, rgba(24,22,15,0) 100%)"></div>

    <div class="position-absolute bottom-0 start-0 w-100 text-white pb-5">
        <div class="container">
            <div style="max-width: 700px">
                <span class="d-inline-flex align-items-center mb-3 px-3 py-2"
                      style="background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.22); backdrop-filter:blur(6px); border-radius:999px; font-size:.72rem; letter-spacing:.14em; font-weight:600;">
                    ASTON SAWARNA &middot; LEBAK
                </span>
                <h1 class="font-display fw-semibold display-4 mb-3" style="line-height:1.12">
                    Istirahat yang terasa<br>seperti pulang.
                </h1>
                <p class="fs-5 mb-0" style="opacity:.88; max-width:520px">
                    Kamar-kamar Aston Sawarna dirancang untuk tidur nyenyak dan pagi yang tenang, di Bayah Lebak.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ================= FORM CARI KAMAR ================= --}}
<div class="container" style="margin-top:-1px; position:relative; z-index:2;">
    <div class="card shadow-lg border-0 p-4" style="border-radius:18px; background:#fff">
        <form method="GET" action="/" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Check-in</label>
                <input type="date" name="checkin" class="form-control" min="{{ today()->toDateString() }}" value="{{ $checkin }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Check-out</label>
                <input type="date" name="checkout" class="form-control" min="{{ today()->addDay()->toDateString() }}" value="{{ $checkout }}">
            </div>
            <div class="col-md-4">
                <button class="btn btn-accent w-100 py-2">Cari kamar kosong</button>
            </div>
        </form>
    </div>
    <div class="d-flex flex-wrap gap-4 justify-content-center mt-3 small text-muted">
        <span>&#10003; Filter tanggal langsung dari sini</span>
        <span>&#10003; Harga per malam, tampil apa adanya</span>
        <span>&#10003; Detail kamar lengkap sebelum booking</span>
    </div>
</div>

{{-- ================= FILOSOFI & VIDEO ================= --}}
<div class="container py-5 mt-5">
    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <h6 class="text-accent fw-bold mb-2 text-uppercase" style="letter-spacing: 2px;">Filosofi Kami</h6>
            <h2 class="font-display fw-bold mb-4" style="font-size: 2.5rem;">Lebih dari Sekadar<br>Menginap.</h2>
            <p class="text-muted" style="line-height: 1.8; font-size: 1.05rem;">
                Di Aston Sawarna, kami percaya bahwa perjalanan bukan hanya tentang sampai di tujuan, tetapi tentang bagaimana Anda beristirahat. Kami merancang setiap sudut kamar, aroma, dan pelayanan untuk menciptakan harmoni—membuat Anda merasa seolah baru saja pulang ke rumah yang tenang di tengah hiruk-pikuk kota.
            </p>
            <div class="d-flex align-items-center mt-4">
                <div class="border-start border-3 border-wine ps-3">
                    <p class="mb-0 fst-italic text-muted">"A home away from home."</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            {{-- Video Pantai / Hotel --}}
            <div class="ratio ratio-16x9 rounded-4 shadow-lg overflow-hidden border" style="border-color: var(--line) !important;">
                {{-- Ganti ID YouTube di bawah ini dengan video pantai/hotel yang lu mau --}}
                <iframe width="560" height="315" src="https://www.youtube.com/embed/g_VX2uwSLqM?si=czSEa2gSImA7cFLv" title="YouTube video player" 
                frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>

{{-- ================= GALERI HOTEL ================= --}}
<div class="py-5" style="background-color: var(--stone);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="font-display fw-bold">Sudut-Sudut Keindahan</h2>
            <p class="text-muted">Jelajahi setiap detail yang telah kami siapkan untuk Anda.</p>
        </div>
        
        <div class="row g-3">
            {{-- Foto 1 (Besar) --}}
            <div class="col-md-8">
                <div class="gallery-item rounded-4 overflow-hidden shadow-sm" style="height: 400px;">
                    {{-- Ganti URL gambar di bawah dengan gambar hotel lu --}}
                    <img src="https://i.pinimg.com/736x/8c/27/26/8c2726b5fafa006a0c3331d813b2ab5d.jpg" class="w-100 h-100 object-fit-cover gallery-img" alt="Villa Room">
                </div>
            </div>
            {{-- Foto 2 (Kecil atas) --}}
            <div class="col-md-4">
                <div class="gallery-item rounded-4 overflow-hidden shadow-sm mb-3" style="height: 190px;">
                    <img src="https://i.pinimg.com/736x/64/73/7f/64737fd617b345e77845f6cd72031d7f.jpg" class="w-100 h-100 object-fit-cover gallery-img" alt="Villa Pool">
                </div>
                {{-- Foto 3 (Kecil bawah) --}}
                <div class="gallery-item rounded-4 overflow-hidden shadow-sm" style="height: 190px;">
                    <img src="https://i.pinimg.com/1200x/c0/2f/01/c02f015c008507f770c110c09a288b00.jpg" class="w-100 h-100 object-fit-cover gallery-img" alt="Villa Lobby">
                </div>
            </div>
        </div>
    </div>
</div>



{{-- ================= DAFTAR KAMAR ================= --}}
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
        <div class="small fw-semibold text-uppercase mb-1" style="letter-spacing:.14em; color:var(--accent, #7b2334)">Kamar Kami</div>
            <h2 class="font-display fw-semibold mb-1">
                {{ $checkin && $checkout ? 'Kamar kosong untuk tanggal pilihanmu' : 'Kamar yang tersedia' }}
            </h2>
            <p class="text-muted mb-0">
                @if ($checkin && $checkout)
                    {{ date('d M', strtotime($checkin)) }} &ndash; {{ date('d M Y', strtotime($checkout)) }}, {{ count($kamars) }} kamar bisa dipesan.
                @else
                    Pilih kamar yang paling pas, lalu masuk untuk menyelesaikan booking.
                @endif
            </p>
        </div>
        @if ($checkin || $checkout)
            <a href="/" class="nav-link-custom">Hapus filter tanggal</a>
        @endif
    </div>

    <div class="row g-4">
        @forelse ($kamars as $kamar)
            <div class="col-md-4">
                <div class="card card-flat h-100 shadow-sm overflow-hidden" style="border-radius:14px">
                    @if (!empty($kamar->foto))
                        <img src="{{ asset('storage/' . $kamar->foto) }}" class="w-100" style="height:190px;object-fit:cover" alt="{{ $kamar->tipe_kamar }}">
                    @else
                        <div class="w-100 d-flex align-items-center justify-content-center text-muted" style="height:190px;background:#E9E4D8">Belum ada foto</div>
                    @endif
                    <div class="card-body">
                        <span class="badge-soft">{{ $kamar->status }}</span>
                        <h5 class="font-display fw-semibold mt-2 mb-1">{{ $kamar->tipe_kamar }}</h5>
                        <p class="text-muted mb-2">Kamar {{ $kamar->nomor_kamar }}</p>
                        <p class="fs-5 fw-bold mb-3">Rp{{ number_format($kamar->harga, 0, ',', '.') }}
                            <small class="fs-6 fw-normal text-muted">/ malam</small></p>

                        <div class="d-flex gap-2">
                            <a href="/room/{{ $kamar->id_kamar }}" class="btn btn-outline-accent flex-fill">Detail</a>
                            @auth
                                @if (auth()->user()->role === 'tamu')
                                    <a href="/booking/{{ $kamar->id_kamar }}" class="btn btn-accent flex-fill">Booking</a>
                                @endif
                            @else
                                <a href="/login" class="btn btn-accent flex-fill">Masuk &amp; booking</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">
                {{ $checkin && $checkout ? 'Semua kamar sudah dipesan di tanggal ini. Coba tanggal lain, ya.' : 'Belum ada kamar tersedia. Mampir lagi nanti, ya.' }}
            </p>
        @endforelse
    </div>
</div>
@endsection