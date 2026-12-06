<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function index()
    {
        // Stored procedure MySQL tidak didukung SQLite, gunakan query biasa
        $kamars = DB::table('kamar')->orderBy('nomor_kamar')->get();

        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_kamar' => 'required|string|max:20',
            'tipe_kamar' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|string|max:30',
            'deskripsi' => 'nullable|string',
            'fasilitas' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        DB::table('kamar')->insert($data);

        return redirect('/kamar')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $kamar = DB::table('kamar')->where('id_kamar', $id)->first() ?? abort(404);

        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nomor_kamar' => 'required|string|max:20',
            'tipe_kamar' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|string|max:30',
            'deskripsi' => 'nullable|string',
            'fasilitas' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $lama = DB::table('kamar')->where('id_kamar', $id)->value('foto');
            if ($lama) {
                Storage::disk('public')->delete($lama);
            }
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        DB::table('kamar')->where('id_kamar', $id)->update($data);

        return redirect('/kamar')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        try {
            DB::table('kamar')->where('id_kamar', $id)->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Kamar ini masih punya riwayat reservasi, tidak bisa dihapus.');
        }

        return back()->with('success', 'Kamar berhasil dihapus.');
    }
}
