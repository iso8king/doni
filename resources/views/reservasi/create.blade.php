@extends('layout')
@section('title', 'Reservasi Manual - ')

@section('content')
<h3 class="fw-bold mb-3">Reservasi Manual (Tamu Walk-in)</h3>
<div class="card card-flat shadow-sm" style="max-width:520px">
    <div class="card-body p-4">
        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="POST" action="/reservasi">
            @csrf
            <label class="form-label">Pelanggan</label>
            <select name="id_pelanggan" class="form-select mb-3" required>
                <option value="">-- pilih --</option>
                @foreach ($pelanggans as $p)
                    <option value="{{ $p->id_pelanggan }}">{{ $p->nama }} ({{ $p->telepon }})</option>
                @endforeach
            </select>

            <label class="form-label">Kamar</label>
            <select name="id_kamar" class="form-select mb-3" required>
                <option value="">-- pilih --</option>
                @foreach ($kamars as $k)
                    <option value="{{ $k->id_kamar }}">{{ $k->tipe_kamar }} - {{ $k->nomor_kamar }} (Rp{{ number_format($k->harga,0,',','.') }})</option>
                @endforeach
            </select>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Check-in</label>
                    <input type="date" name="checkin" class="form-control" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Check-out</label>
                    <input type="date" name="checkout" class="form-control" required>
                </div>
            </div>
            <p class="text-muted small">Belum ada pelanggan? <a href="/pelanggan/create">Tambah dulu di sini</a>.</p>
            <button class="btn btn-accent w-100">Simpan Reservasi</button>
        </form>
    </div>
</div>
@endsection
