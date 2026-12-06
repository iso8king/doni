<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = DB::table('pelanggan')->get();

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        DB::table('pelanggan')->insert($data);

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $pelanggan = DB::table('pelanggan')->where('id_pelanggan', $id)->first() ?? abort(404);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        DB::table('pelanggan')->where('id_pelanggan', $id)->update($data);

        return redirect('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        try {
            DB::table('pelanggan')->where('id_pelanggan', $id)->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Pelanggan ini masih punya riwayat reservasi, tidak bisa dihapus.');
        }

        return back()->with('success', 'Pelanggan berhasil dihapus.');
    }
}
