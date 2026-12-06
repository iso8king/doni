@extends('layout')

@section('title', 'Pembayaran - Aston Sawarna')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card shadow-sm border-0" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom pt-4 pb-3 px-4">
                    <h4 class="font-display fw-semibold mb-1">Instruksi Pembayaran</h4>
                    <p class="text-muted mb-0">Selesaikan pembayaran untuk mengamankan kamar Anda.</p>
                </div>
                
                <div class="card-body p-4">
                    
                    {{-- Notif Error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="alert alert-warning mb-4">
                        <strong>Total Tagihan: Rp {{ number_format($booking->total_harga ?? 0, 0, ',', '.') }}</strong><br>
                        Selesaikan pembayaran sebelum <strong>{{ date('d M Y H:i', strtotime($booking->batas_bayar ?? '+1 day')) }}</strong>.
                    </div>

                    <div class="text-center mb-3">
    {{-- Gambar QRIS dibungkus <a> biar bisa diklik & dibuka di tab baru --}}
    <a href="{{ asset('images/qris.png') }}" target="_blank" title="Klik untuk memperbesar">
        <img src="{{ asset('images/qris.png') }}" alt="QRIS Aston Sawarna" class="img-fluid border p-2 rounded" style="max-height: 250px; cursor: pointer;">
    </a>
    
    {{-- Tombol Download --}}
    <div class="mt-2">
        <a href="{{ asset('images/qris.png') }}" download="QRIS_AstonSawarna.png" class="btn btn-sm btn-outline-secondary">
            ⬇️ Download Gambar QRIS
        </a>
    </div>
</div>
                            
                            <h6 class="fw-bold mb-3 mt-4">Atau Transfer Bank:</h6>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-1"><strong>Bank BRI</strong></p>
                                <h5 class="mb-1 fw-bold">0005-0120-2737-506</h5>
                                <p class="mb-0 text-muted">a.n. Doni Hermawan</p>
                            </div>
                        </div>

                        {{-- Kanan: Form Upload --}}
                        <div class="col-md-6 ps-md-4">
                            <h6 class="fw-bold mb-3">2. Upload Bukti Transfer</h6>
                            <form action="/booking/{{ $booking->id_reservasi }}/bayar" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="mb-3">
                                    <label class="form-label text-muted small">Pilih foto/screenshot bukti transfer</label>
                                    <input type="file" name="bukti" class="form-control" accept="image/*" required>
                                </div>
                                
                                <button type="submit" class="btn w-100 py-2 text-white fw-semibold" style="background-color: #7b2334;">
                                    Kirim Bukti Pembayaran
                                </button>
                            </form>
                            
                            <div class="text-center mt-3">
                                <a href="/booking" class="text-decoration-none text-muted small">Batal & Kembali</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection