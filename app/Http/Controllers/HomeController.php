<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa; 
class HomeController extends Controller
{
    public function home() {
        $data = "Azka Reza Aditya - 5A Informatika";
        $angka = 2310631170127;
        $mahasiswa = Mahasiswa::all(); // ambil semua data mahasiswa
        return view('home', compact('data', 'angka', 'mahasiswa'));
    }
}
