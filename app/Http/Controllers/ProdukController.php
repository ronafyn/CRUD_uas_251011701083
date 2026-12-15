<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        return view('produk.index', ['produks' => Produk::all()]);
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, 'required');
        $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        Produk::create($data);
        return redirect()->route('produk.index')->with('sukses', 'Produk ditambahkan.');
    }

    public function show(Produk $produk)
    {
        return view('produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request, 'nullable');
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($produk->gambar);
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }
        $produk->update($data);
        return redirect()->route('produk.index')->with('sukses', 'Produk diubah.');
    }

    public function destroy(Produk $produk)
    {
        Storage::disk('public')->delete($produk->gambar);
        $produk->delete();
        return redirect()->route('produk.index')->with('sukses', 'Produk dihapus.');
    }

    public function cetak()
    {
        return Pdf::loadView('produk.pdf', ['produks' => Produk::all()])->download('laporan-produk.pdf');
    }

    private function validasi(Request $request, $wajibGambar)
    {
        return $request->validate([
            'gambar' => "$wajibGambar|image|max:2048",
            'nama_produk' => 'required|max:100',
            'kategori' => 'required|max:50',
            'harga' => 'required|integer|min:0',
            'deskripsi' => 'required',
        ]);
    }
}