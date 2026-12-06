@extends('layout')
@section('title', 'Data Pelanggan - Aston Sawarna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Data Pelanggan</h3>
    <a href="/pelanggan/create" class="btn btn-accent">+ Tambah Pelanggan</a>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

<div class="card card-flat shadow-sm">
    <div class="table-responsive">
        <table class="table table-borderless mb-0 align-middle">
            <thead><tr class="text-muted small">
                <th class="ps-4">Nama</th><th>Telepon</th><th>Alamat</th><th class="text-end pe-4">Aksi</th>
            </tr></thead>
            <tbody>
                @forelse ($pelanggans as $p)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $p->nama }}</td>
                        <td>{{ $p->telepon }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td class="text-end pe-4">
                            <a href="/pelanggan/{{ $p->id_pelanggan }}/edit" class="btn btn-outline-accent btn-sm">Edit</a>
                            <form method="POST" action="/pelanggan/{{ $p->id_pelanggan }}" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
