<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    public function show(int $id)
    {
        $kamar = DB::table('kamar')->where('id_kamar', $id)->first() ?? abort(404);

        return view('room.detail', compact('kamar'));
    }
}
