@extends('layout')
@section('title', 'Masuk - Aston Sawarna')

@section('content')
@php
    // Foto panel kiri: taruh/ganti file di public/images/login.jpg
    $loginFotoPath = public_path('images/login.jpg');
    $loginFotoAda  = file_exists($loginFotoPath);
@endphp

<div class="login-wrapper">

    {{-- SISI KIRI: GAMBAR --}}
    <div class="login-image-side"
         @if ($loginFotoAda)
             style="background-image:url('{{ asset('images/login.jpg') }}?v={{ filemtime($loginFotoPath) }}'); background-size:cover; background-position:center;"
         @endif>
        <div class="position-absolute bottom-20 start-0 p-5 text-white z-3" style="z-index: 10;">
            <h1 class="font-display fw-bold" style="font-size: 3rem;">Aston Sawarna.</h1>
            <p class="fs-5 opacity-75">Tempat menginap yang terasa seperti pulang.</p>
        </div>
    </div>

    {{-- SISI KANAN: FORM --}}
    <div class="login-form-side">
        <div class="login-form-container">

            <div class="mb-5">
                <h2 class="font-display fw-bold mb-2" style="color: var(--ink);">Selamat Datang</h2>
                <p class="text-muted">Silakan masuk untuk melanjutkan reservasi Anda.</p>
            </div>

            <form method="POST" action="/login">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small mb-3 border-0" style="background: rgba(220, 53, 69, 0.1); color: #dc3545;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                </div>

                <button type="submit" class="btn btn-accent w-100 py-2.5 fw-bold" style="border-radius: 12px; font-size: 1rem; letter-spacing: 0.5px;">
                    Masuk
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Baru di sini? <a href="/register" class="login-link" style="color:var(--wine); font-weight:600; text-decoration:none;">Buat akun</a></p>
                <a href="/" class="d-inline-block mt-3 text-muted small text-decoration-none">
                    &larr; Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
