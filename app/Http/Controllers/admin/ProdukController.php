<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Table;

class ProdukController extends Controller
{
    // Menampilkan halaman daftar produk
    public function index(Request $request)
    {
        // Pencarian berdasarkan input 'search'
        $menus = Menu::when($request->search, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhere('category', 'like', '%' . $search . '%');
        })->paginate(4); // Pagination dengan 10 item per halaman

        $tables = Table::all(); // Ambil semua data meja

        return view('admin.produk.index', compact('menus', 'tables'));
    }


    // Menambahkan produk baru
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Upload gambar
        $imagePath = $request->file('image')->store('menu_images', 'public');

        // Menyimpan data produk baru
        Menu::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'category' => $request->category, // jika ada kategori
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }
}
