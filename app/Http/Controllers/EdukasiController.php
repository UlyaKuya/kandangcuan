<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Edukasi;
use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    public function index()
    {
        $pakets = Paket::all(); // ambil data paket
        return view('edukasi', compact('pakets')); // kirim ke blade
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
            'paket' => 'required',
            'tanggal_kunjungan' => 'required|date',
        ]);

        Edukasi::create($request->all());

        return back()->with('success', 'Pendaftaran berhasil');
    }
}
