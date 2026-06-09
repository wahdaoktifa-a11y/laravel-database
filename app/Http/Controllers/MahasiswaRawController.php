<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaRawController extends Controller
{
    public function index()
    {
       $mahasiswa = DB::select("SELECT * FROM mahasiswa");
        return view('raw.index', compact('mahasiswa'));
    }

    public function create()
    {
        return view('raw.create');
    }

    public function store(Request $request)
    {
        DB::insert(
            "INSERT INTO mahasiswa(nim,nama,jurusan,created_at,updated_at)
            VALUES(?,?,?,?,?)",
            [
                $request->nim,
                $request->nama,
                $request->jurusan,
                now(),
                now()
            ]
        );

        return redirect('/raw');
    }

    public function edit($id)
    {
        $mahasiswa = DB::select(
            "SELECT * FROM mahasiswa WHERE id=?",
            [$id]
        );

        return view('raw.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        DB::update(
            "UPDATE mahasiswa
             SET nim=?, nama=?, jurusan=?, updated_at=?
             WHERE id=?",
            [
                $request->nim,
                $request->nama,
                $request->jurusan,
                now(),
                $id
            ]
        );

        return redirect('/raw');
    }

    public function destroy($id)
    {
        DB::delete(
            "DELETE FROM mahasiswa WHERE id=?",
            [$id]
        );

        return redirect('/raw');
    }
}

