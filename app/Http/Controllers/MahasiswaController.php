<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // tampilkan form tambah mahasiswa
    public function create()
    {
        return view('create');
    }

    // simpan data mahasiswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'npm' => 'required|unique:mahasiswa',
            'prodi' => 'required',
            'fakultas' => 'required',
            'semester' => 'required|integer',
        ]);

        Mahasiswa::create($request->all());

        return redirect('/home')->with('success', 'Mahasiswa berhasil ditambahkan!');
    }
}
