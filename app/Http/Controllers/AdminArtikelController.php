<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminArtikelController extends Controller
{
    // Menampilkan daftar artikel
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = (int) $request->input('per_page', 5);

        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        $artikels = Artikel::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

        return view('admin.artikel.index', compact(
            'artikels',
            'search',
            'perPage'
        ));
    }

    // Form tambah artikel
    public function create()
    {
        return view('admin.artikel.create');
    }

    // Menyimpan artikel baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Draft,Publikasi',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/artikel');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $gambar = $request->file('gambar');
            $namaGambar = Str::uuid() . '.' . $gambar->extension();

            $gambar->move($folder, $namaGambar);

            $validated['gambar'] = $namaGambar;
        }

        Artikel::create($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan!');
    }

    // Detail artikel
    public function show(Artikel $artikel)
    {
        return view('admin.artikel.show', compact('artikel'));
    }

    // Form edit artikel
    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    // Memperbarui artikel
    public function update(Request $request, Artikel $artikel)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Draft,Publikasi',
        ]);

        unset($validated['gambar']);

        if ($request->hasFile('gambar')) {
            $folder = public_path('images/artikel');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $gambar = $request->file('gambar');
            $namaGambar = Str::uuid() . '.' . $gambar->extension();

            $gambar->move($folder, $namaGambar);

            // Hapus gambar lama setelah gambar baru berhasil disimpan
            if ($artikel->gambar) {
                $gambarLama = $folder . '/' . basename($artikel->gambar);

                if (is_file($gambarLama)) {
                    unlink($gambarLama);
                }
            }

            $validated['gambar'] = $namaGambar;
        }

        $artikel->update($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    // Menghapus artikel
    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar) {
            $gambar = public_path(
                'images/artikel/' . basename($artikel->gambar)
            );

            if (is_file($gambar)) {
                unlink($gambar);
            }
        }

        $artikel->delete();

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }

    // Export laporan PDF
    public function laporanPdf()
    {
        $artikels = Artikel::latest()->get();

        $pdf = Pdf::loadView('admin.artikel.pdf', compact('artikels'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-artikel-wrapstation.pdf');
    }
}
