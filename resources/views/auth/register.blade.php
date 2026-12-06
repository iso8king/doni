@extends('layout')
@section('title', 'Daftar - Aston Sawarna')

@section('content')
<div class="card card-flat shadow-sm mx-auto mt-4" style="max-width: 420px">
    <div class="card-body p-4">
        <h3 class="font-display fw-semibold mb-1">Buat akun</h3>
        <p class="text-muted">Cuma sebentar, lalu kamu bisa pilih kamar favorit di Aston Sawarna.</p>

        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

        <form method="POST" action="/register">
            @csrf
            <input name="name" class="form-control mb-3" placeholder="Nama lengkap" value="{{ old('name') }}" required>
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password (minimal 8 karakter)" required>
            <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Ulangi password" required>
            <button class="btn btn-accent w-100">Daftar sekarang</button>
        </form>
        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="/login">Masuk</a></p>
    </div>
</div>
@endsection
