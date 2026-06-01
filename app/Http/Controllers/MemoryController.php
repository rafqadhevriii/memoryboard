<?php

namespace App\Http\Controllers;

use App\Models\Memory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class MemoryController extends Controller
{
    // 1. HALAMAN UTAMA (BOARD)
    public function index(Request $request)
    {
        $query = Memory::query();

        // Pencarian Teks Aman untuk MongoDB (Logical Grouping)
        if ($request->has('search') && $request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('content', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        // Filter Berdasarkan Kategori
        if ($request->has('category') && $request->category !== 'ALL') {
            $query->where('category', strtoupper(trim($request->category)));
        }

        // Filter Berdasarkan Status
        if ($request->has('status') && $request->status !== 'ALL') {
            $query->where('status', strtoupper($request->status));
        }

        // Pengurutan Berdasarkan Tanggal
        $sortOrder = 'desc';
        if ($request->date === 'OLDEST') {
            $sortOrder = 'asc';
        }
        $query->orderBy('created_at', $sortOrder);

        $memories = $query->get();

        // Mengambil daftar kategori dari koleksi master Category (Enteng & Anti-Crash)
        $categories = Category::pluck('name')->toArray();

        return view('board', compact('memories', 'categories'));
    }

    // 2. PROSES SIMPAN MEMORI BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string',
            'status' => 'string',
            'location' => 'nullable|string',
        ]);

        $tagsArray = [];
        if ($request->filled('friends')) {
            $tagsArray = array_map('trim', explode(',', $request->friends));
        }

        $validated['category'] = strtoupper(trim($request->input('category', 'NOTE')));
        $validated['status'] = strtoupper($request->input('status', 'PUBLISHED'));
        $validated['tags'] = $tagsArray;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('memories', 'public');
            $validated['image_url'] = '/storage/' . $path;
        } else {
            $validated['image_url'] = null;
        }

        if ($request->filled('created_at')) {
            $validated['created_at'] = new Carbon($request->created_at);
        }

        Memory::create($validated);

        return redirect()->route('board.index')->with('success', 'Momen indah berhasil diabadikan!');
    }

    // 3. HALAMAN DETAIL MEMORI
    public function show($id)
    {
        $memory = Memory::findOrFail($id);
        return view('memories.show', compact('memory'));
    }

    // 4. HALAMAN EDIT MEMORI
    public function edit($id)
    {
        $memory = Memory::findOrFail($id);
        return view('memories.edit', compact('memory'));
    }

    // 5. PROSES UPDATE MEMORI (BAGIAN YANG TERPOTONG TADI)
    public function update(Request $request, $id)
    {
        $memory = Memory::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required|string',
            'status' => 'string',
            'location' => 'nullable|string',
        ]);

        $tagsArray = [];
        if ($request->filled('friends')) {
            $tagsArray = array_map('trim', explode(',', $request->friends));
        }

        $validated['category'] = strtoupper(trim($request->input('category', 'NOTE')));
        $validated['status'] = strtoupper($request->input('status', 'PUBLISHED'));
        $validated['tags'] = $tagsArray;

        if ($request->hasFile('image')) {
            // Hapus berkas gambar lama di storage jika user mengunggah foto baru
            if ($memory->image_url) {
                $oldPath = str_replace('/storage/', '', $memory->image_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('memories', 'public');
            $validated['image_url'] = '/storage/' . $path;
        }

        if ($request->filled('created_at')) {
            $validated['created_at'] = new Carbon($request->created_at);
        }

        $memory->update($validated);

        return redirect()->route('board.index')->with('success', 'Momen indah berhasil diperbarui!');
    }

    // 6. PROSES HAPUS MEMORI
    public function destroy($id)
    {
        $memory = Memory::findOrFail($id);

        // Hapus aset gambar dari storage agar tidak memenuhi penyimpanan lokal
        if ($memory->image_url) {
            $oldPath = str_replace('/storage/', '', $memory->image_url);
            Storage::disk('public')->delete($oldPath);
        }

        $memory->delete();

        return redirect()->route('board.index')->with('success', 'Momen berhasil dihapus dari mading.');
    }
}
