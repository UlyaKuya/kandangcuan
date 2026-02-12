<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // WAJIB TAMBAH INI

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get(); // ambil data produk
        return view('home', compact('products'));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }
}
