<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class HalamanController extends Controller
{
    public function index()
    {
        return view('publik.index', ['produks' => Produk::latest()->get()]);
    }
}