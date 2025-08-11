<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Tambahkan ini

class MenuController extends Controller
{
    // Menampilkan halaman daftar menu
    public function index()
    {
        // Mengambil semua data dari tabel menus
        $menus = DB::table('menus')->get();

        // Mengirimkan data ke view menu.index
        return view('menu.index', compact('menus'));
    }


    // Menambahkan menu ke keranjang
    public function addToCart(Request $request, $id)
    {
        // Logika untuk menambahkan ke keranjang
        return response()->json(['message' => 'Menu berhasil ditambahkan ke keranjang.']);
    }
}
