<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. TAMPILKAN HALAMAN UTAMA KATEGORI
    public function index()
    {
        $categories = Category::orderBy('created_at', 'desc')->get();
        return view('categories.index', compact('categories'));
    }

    // 2. SIMPAN KATEGORI BARU
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:categories,name|max:30',
        ]);

        Category::create([
            'name' => strtoupper(trim($request->name)),
            'slug' => strtolower(str_replace(' ', '-', $request->name))
        ]);

        // Hapus cache agar sinkron ke halaman utama
        cache()->forget('memory_categories');

        return redirect()->back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    // 3. PROSES UPDATE / EDIT KATEGORI
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:30|unique:categories,name,' . $id,
        ]);

        $category->update([
            'name' => strtoupper(trim($request->name)),
            'slug' => strtolower(str_replace(' ', '-', $request->name))
        ]);

        // Hapus cache agar sinkron ke halaman utama
        cache()->forget('memory_categories');

        return redirect()->back()->with('success', 'Nama kategori berhasil diperbarui!');
    }

    // 4. HAPUS KATEGORI
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        // Hapus cache agar sinkron ke halaman utama
        cache()->forget('memory_categories');

        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }
}
