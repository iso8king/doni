@extends('layout')
@section('title', 'Edit Pelanggan - Aston Sawarna')

@section('content')
<h3 class="fw-bold mb-3">Edit Pelanggan</h3>
<div class="card card-flat shadow-sm" style="max-width:480px">
    <div class="card-body p-4">
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="POST" action="/pelanggan/{{ $pelanggan->id_pelanggan }}">
            @csrf @method('PUT')
            <label class="form-label">Nama</label>
            <input name="nama" class="form-control mb-3" value="{{ old('nama', $pelanggan->nama) }}" required>
            <label class="form-label">Telepon</label>
            <input name="telepon" class="form-control mb-3" value="{{ old('telepon', $pelanggan->telepon) }}" required>
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control mb-4" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
            <button class="btn btn-accent w-100">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
