@extends('layout')
@section('title', 'Booking - Webvilla')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 520px">
    <div class="card-body p-4">
        <h3 class="fw-bold mb-1">{{ $kamar->tipe_kamar }}</h3>
        <p class="text-muted">Kamar {{ $kamar->nomor_kamar }} · Rp{{ number_format($kamar->harga, 0, ',', '.') }} / malam</p>

        @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

        @if ($terisi->isNotEmpty())
            <div class="alert alert-warning">
                Sudah terisi:
                @foreach ($terisi as $t)
                    <div>{{ date('d/m/Y', strtotime($t->checkin)) }} - {{ date('d/m/Y', strtotime($t->checkout)) }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/booking/{{ $kamar->id_kamar }}">
            @csrf
            <label class="form-label">Nomor telepon</label>
            <input name="telepon" class="form-control mb-3" value="{{ old('telepon', $pelanggan->telepon ?? '') }}" required>
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control mb-3" required>{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Check-in</label>
                    <input type="date" id="checkin" name="checkin" class="form-control" min="{{ today()->toDateString() }}" value="{{ old('checkin') }}" required>
                </div>
                <div class="col mb-3">
                    <label class="form-label">Check-out</label>
                    <input type="date" id="checkout" name="checkout" class="form-control" min="{{ today()->addDay()->toDateString() }}" value="{{ old('checkout') }}" required>
                </div>
            </div>
            <p class="fs-5 fw-bold" id="total">Pilih tanggal untuk melihat total.</p>
            <button class="btn btn-gold w-100">Pesan sekarang</button>
        </form>
    </div>
</div>

<script>
    const harga = {{ (float) $kamar->harga }};
    const masuk = document.getElementById('checkin');
    const keluar = document.getElementById('checkout');

    function hitung() {
        const malam = (new Date(keluar.value) - new Date(masuk.value)) / 86400000;
        document.getElementById('total').textContent = malam > 0
            ? `${malam} malam · Total Rp${(malam * harga).toLocaleString('id-ID')}`
            : 'Pilih tanggal untuk melihat total.';
    }
    masuk.addEventListener('change', hitung);
    keluar.addEventListener('change', hitung);
    hitung();
</script>
@endsection
