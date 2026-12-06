@extends('layout')
@section('title', 'Edit Kamar - Aston Sawarna')

@section('content')
<h3 class="fw-bold mb-3">Edit Kamar</h3>
<div class="card card-flat shadow-sm" style="max-width:560px">
    <div class="card-body p-4">
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        @if (!empty($kamar->foto))
            <img src="{{ asset('storage/' . $kamar->foto) }}" class="w-100 rounded-3 mb-3" style="height:160px;object-fit:cover">
        @endif
        <form method="POST" action="/kamar/{{ $kamar->id_kamar }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <label class="form-label">Nomor kamar</label>
            <input name="nomor_kamar" class="form-control mb-3" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required>

            <label class="form-label">Tipe kamar</label>
            <input name="tipe_kamar" class="form-control mb-3" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" required>

            <label class="form-label">Harga / malam (Rp)</label>
            <input type="number" name="harga" class="form-control mb-3" value="{{ old('harga', $kamar->harga) }}" required>

            <label class="form-label">Status</label>
            <select name="status" class="form-select mb-3">
                <option value="tersedia" @selected($kamar->status === 'tersedia')>Tersedia</option>
                <option value="perbaikan" @selected($kamar->status === 'perbaikan')>Perbaikan</option>
            </select>

            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control mb-3" rows="3">{{ old('deskripsi', $kamar->deskripsi) }}</textarea>

            <label class="form-label">Fasilitas <span class="text-muted">(pisahkan dengan koma)</span></label>
            <input name="fasilitas" class="form-control mb-3" value="{{ old('fasilitas', $kamar->fasilitas) }}">

            <label class="form-label">Ganti foto <span class="text-muted">(kosongkan jika tidak diubah)</span></label>
            <input type="file" name="foto" class="form-control mb-4" accept="image/*">

            <button class="btn btn-accent w-100">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
