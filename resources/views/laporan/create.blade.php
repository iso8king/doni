<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - Webvilla</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <nav class="bg-slate-900 text-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <a href="/kamar" class="font-bold text-lg tracking-wide">Webvilla</a>
            <div class="flex items-center gap-4 text-sm">
                <a href="/kamar" class="text-slate-300 hover:text-white">Kamar</a>
                <a href="/pelanggan" class="text-slate-300 hover:text-white">Pelanggan</a>
                <a href="/reservasi" class="text-slate-300 hover:text-white">Reservasi</a>
                <a href="/laporan" class="text-white font-semibold">Laporan</a>
            </div>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-4 py-8">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Buat Laporan</h1>
                <p class="text-sm text-slate-500 mt-0.5">Atur periode atau catatan rekapitulasi villa.</p>
            </div>
            <a href="/laporan" class="px-3.5 py-2 text-sm font-medium bg-white border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            @if ($errors->any())
                <div class="mb-5 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/laporan" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="judul" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Judul Laporan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Rekap Reservasi Desember 2026" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tanggal Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="tanggal_akhir" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Tanggal Akhir <span class="text-red-500">*</span>
                        </label>
                        <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ old('tanggal_akhir') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label for="catatan" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Catatan Tambahan
                    </label>
                    <textarea id="catatan" name="catatan" rows="3" placeholder="Tuliskan catatan ringkasan jika diperlukan..."
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('catatan') }}</textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="/laporan" class="px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-900">Batal</a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-semibold bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-sm transition cursor-pointer">
                        Simpan Laporan
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>