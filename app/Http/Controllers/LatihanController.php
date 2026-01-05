<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    //Fungsi untuk menangani halaman latihan
    public function index()
    {
        $data_mhs = Mahasiswa ::all();
        return view('latihan', ['para_mahasiswa' => $data_mhs]);
    }

    public function create()
    {
        return view('tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama' => 'required',
            'NIM' => 'required',
            'Jurusan' => 'required',
        ]);

        Mahasiswa::create([
            'Nama' => $request->Nama,
            'NIM' => $request->NIM,
            'Jurusan' => $request->Jurusan,
        ]);

        return redirect('/belajar')->with('Success', 'Data Berhasil Disimpan!');
    }
}
