<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Inertia\Inertia; 

class ProdukController extends Controller
{
    public function index()
    {
        return Inertia::render('Produk/Index', [
            'produks' => Produk::latest()->paginate(10)
        ]);
    }

    public function create()
    {
        return Inertia::render('Produk/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')
                         ->with('message', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        // Biasanya tidak digunakan di stack Inertia, karena data detail sudah bisa dikirim ke halaman edit.
        // Tapi jika diperlukan, bisa dibuatkan halaman Show.vue
    }

    public function edit(Produk $produk)
    {
        return Inertia::render('Produk/Edit', [
            'produk' => $produk
        ]);
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $produk->update($request->all());

        return redirect()->route('produk.index')
                         ->with('message', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')
                         ->with('message', 'Produk berhasil dihapus.');
    }
}
