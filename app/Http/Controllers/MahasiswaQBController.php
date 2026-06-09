<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaQBController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::table('mahasiswa')->get();

        return view('qb.index', compact('mahasiswa'));
    }

    public function store(Request $request)
    {
        DB::table('mahasiswa')->insert([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jurusan' => $request->jurusan,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/qb');
    }

    public function edit($id)
    {
        $mahasiswa = DB::table('mahasiswa')
            ->where('id', $id)
            ->first();

        return view('qb.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        DB::table('mahasiswa')
            ->where('id', $id)
            ->update([
                'nim' => $request->nim,
                'nama' => $request->nama,
                'jurusan' => $request->jurusan,
                'updated_at' => now()
            ]);

        return redirect('/qb');
    }

    public function destroy($id)
    {
        DB::table('mahasiswa')
            ->where('id', $id)
            ->delete();

        return redirect('/qb');
    }
}