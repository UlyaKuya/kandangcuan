<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Tampilkan form create
    public function create()
    {
        return view('products.create'); // Blade multi-foto
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'fotos.*' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Simpan produk utama
        $product = Product::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);

        // Simpan semua foto
        if($request->hasFile('fotos')){
            foreach($request->file('fotos') as $foto){
                $path = $foto->store('products', 'public');
                $product->photos()->create(['foto' => $path]);
            }
        }

        return redirect('/')->with('success', 'Produk berhasil ditambahkan');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $product = Product::with('photos')->findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Update produk
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'fotos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);

        // Tambahkan foto baru jika ada
        if($request->hasFile('fotos')){
            foreach($request->file('fotos') as $foto){
                $path = $foto->store('products', 'public');
                $product->photos()->create(['foto' => $path]);
            }
        }

        return redirect('/admin/produk/edit/'.$id)->with('success', 'Produk berhasil diperbarui');
    }
}
