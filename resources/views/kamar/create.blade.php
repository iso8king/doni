@extends('layout')
@section('title', 'Tambah Kamar - Aston Sawarna')

@section('content')
<h3 class="fw-bold mb-3">Tambah Kamar</h3>
<div class="card card-flat shadow-sm" style="max-width:560px">
    <div class="card-body p-4">
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="POST" action="/kamar" enctype="multipart/form-data">
            @csrf
            <label class="form-label">Nomor kamar</label>
            <input name="nomor_kamar" class="form-control mb-3" value="{{ old('nomor_kamar') }}" required>

            <label class="form-label">Tipe kamar</label>
            <input name="tipe_kamar" class="form-control mb-3" value="{{ old('tipe_kamar') }}" required>

            <label class="form-label">Harga / malam (Rp)</label>
            <input type="number" name="harga" class="form-control mb-3" value="{{ old('harga') }}" required>

            <label class="form-label">Status</label>
            <select name="status" class="form-select mb-3">
                <option value="tersedia">Tersedia</option>
                <option value="perbaikan">Perbaikan</option>
            </select>

            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control mb-3" rows="3">{{ old('deskripsi') }}</textarea>

            <label class="form-label">Fasilitas <span class="text-muted">(pisahkan dengan koma)</span></label>
            <input name="fasilitas" class="form-control mb-3" placeholder="AC, WiFi, TV, Sarapan" value="{{ old('fasilitas') }}">

            <label class="form-label">Foto kamar</label>
            <input type="file" name="foto" class="form-control mb-4" accept="image/*">

            <button class="btn btn-accent w-100">Simpan</button>
        </form>
    </div>
</div>
@endsection
