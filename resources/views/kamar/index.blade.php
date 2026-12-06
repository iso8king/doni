@extends('layout')
@section('title', 'Kelola Kamar - Aston Sawarna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Kelola Kamar</h3>
    <a href="/kamar/create" class="btn btn-accent">+ Tambah Kamar</a>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

<div class="row g-3">
    @forelse ($kamars as $kamar)
        <div class="col-md-4">
            <div class="card card-flat h-100 shadow-sm overflow-hidden">
                @if (!empty($kamar->foto))
                    <img src="{{ asset('storage/' . $kamar->foto) }}" class="w-100" style="height:160px;object-fit:cover" alt="{{ $kamar->tipe_kamar }}">
                @else
                    <div class="w-100 d-flex align-items-center justify-content-center text-muted" style="height:160px;background:#E5E7EB">Belum ada foto</div>
                @endif
                <div class="card-body">
                    <span class="badge-soft">{{ $kamar->status }}</span>
                    <h5 class="fw-bold mt-2 mb-1">{{ $kamar->tipe_kamar }}</h5>
                    <p class="text-muted mb-2">Kamar {{ $kamar->nomor_kamar }}</p>
                    <p class="fw-bold mb-3">Rp{{ number_format($kamar->harga, 0, ',', '.') }} / malam</p>
                    <div class="d-flex gap-2">
                        <a href="/kamar/{{ $kamar->id_kamar }}/edit" class="btn btn-outline-accent btn-sm flex-fill">Edit</a>
                        <form method="POST" action="/kamar/{{ $kamar->id_kamar }}" class="flex-fill" onsubmit="return confirm('Hapus kamar ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm w-100">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada kamar. Klik "Tambah Kamar" untuk mulai.</p>
    @endforelse
</div>
@endsection