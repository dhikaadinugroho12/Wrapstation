<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class AdminGaleriController extends Controller
{
    // Menampilkan data galeri dengan fitur pencarian dan pagination
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mengatur jumlah data per halaman
        $perPage = (int) $request->input('per_page', 5);

        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        // Query data galeri
        $galeri = Galeri::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.galeri.index', compact(
            'galeri',
            'search',
            'perPage'
        ));
    }

    // Menampilkan halaman tambah galeri
    public function create()
    {
        return view('admin.galeri.create');
    }

    // Menyimpan data galeri
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');

            $namaFile = time() . '_' . uniqid() . '.' .
                $file->getClientOriginalExtension();

            $file->move(public_path('images/galeri'), $namaFile);

            $validated['gambar'] = 'images/galeri/' . $namaFile;
        }

        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan!');
    }

    // Menampilkan detail galeri
    public function show(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('admin.galeri.show', compact('galeri'));
    }

    // Menampilkan halaman edit galeri
    public function edit(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('admin.galeri.edit', compact('galeri'));
    }

    // Memperbarui data galeri
    public function update(Request $request, string $id)
    {
        $galeri = Galeri::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');

            $namaFile = time() . '_' . uniqid() . '.' .
                $file->getClientOriginalExtension();

            $file->move(public_path('images/galeri'), $namaFile);

            $validated['gambar'] = 'images/galeri/' . $namaFile;
        } else {
            unset($validated['gambar']);
        }

        $galeri->update($validated);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui!');
    }

    // Menghapus data galeri
    public function destroy(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus!');
    }
}
