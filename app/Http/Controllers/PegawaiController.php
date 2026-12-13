<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawais = Pegawai::orderBy('id', 'asc')->get();

        return view('home', ['pegawais' => $pegawais]);
    }

    public function createView()
    {
        return view('tambah');
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:150',
            'posisi' => 'required|string|max:100',
            'gaji'   => 'required|numeric|min:0',
        ]);

        Pegawai::create([
            'nama'   => $validated['nama'],
            'posisi' => $validated['posisi'],
            'gaji'   => (int) $validated['gaji'],
        ]);

        return redirect('/')->with('success', 'Data berhasil ditambahkan');
    }
}
