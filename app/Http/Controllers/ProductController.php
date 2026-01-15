<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
// Anda bisa tambahkan use Illuminate\Support\Facades\File; jika ingin menghapus file foto

class ProductController extends Controller
{
    // 1. READ: Menampilkan daftar produk
    public function index()
    {
        $products = Product::all();
        return view('product.index', compact('products')); // <<< WEB CRUD
    }

    // 2. CREATE: Menampilkan form tambah
    public function create()
    {
        return view('product.create');
    }

    // 3. STORE: Menyimpan data baru
    public function store(Request $request)
    {
        // SINKRONKAN VALIDASI DENGAN MIGRATIONS (harga_satuan dan stok)
        $request->validate([
            'nama_produk' => 'required|max:255',
            'stok' => 'required|integer|min:0', // Wajib ada
            'harga_satuan' => 'required|numeric|min:0', // Field dari Migrations
            'deskripsi_produk' => 'nullable',
            // Kita abaikan upload foto untuk menyederhanakan tugas
        ]);

        // Simpan data
        Product::create($request->only('nama_produk', 'stok', 'harga_satuan', 'deskripsi_produk', 'foto_produk'));

        return redirect()->route('product.index') // <<< WEB CRUD
                         ->with('success', 'Produk Berhasil Ditambahkan.');
    }

    // show() diabaikan untuk tugas dasar

    // 4. EDIT: Menampilkan form edit
    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    // 5. UPDATE: Mengupdate data
    public function update(Request $request, Product $product)
    {
        // SINKRONKAN VALIDASI
        $request->validate([
            'nama_produk' => 'required|max:255',
            'stok' => 'required|integer|min:0',
            'harga_satuan' => 'required|numeric|min:0',
            'deskripsi_produk' => 'nullable',
        ]);

        $product->update($request->only('nama_produk', 'stok', 'harga_satuan', 'deskripsi_produk'));

        return redirect()->route('product.index') // <<< WEB CRUD
                         ->with('success', 'Produk Berhasil Diperbarui.');
    }

    // 6. DESTROY: Menghapus data
    public function destroy(Product $product)
    {
        // Logika hapus foto diabaikan, kita hanya hapus data di DB
        $product->delete();

        return redirect()->route('product.index') // <<< WEB CRUD
                         ->with('success', 'Produk Berhasil Dihapus.');
    }
}
