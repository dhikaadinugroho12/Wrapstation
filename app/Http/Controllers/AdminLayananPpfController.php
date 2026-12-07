<?php

namespace App\Http\Controllers;

use App\Models\LayananPpf;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminLayananPpfController extends Controller
{
    // Menampilkan daftar layanan
    public function index(Request $request)
    {
        $search = $request->input('search');

        $perPage = (int) $request->input('per_page', 5);

        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        $layanan = LayananPpf::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_layanan', 'like', "%{$search}%")
                    ->orWhere('jenis_kendaraan', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.layanan-ppf.index', compact(
            'layanan',
            'search',
            'perPage'
        ));
    }

    // Menampilkan detail layanan
    public function show(LayananPpf $layanan_ppf)
    {
        return view('admin.layanan-ppf.show', [
            'layanan' => $layanan_ppf
        ]);
    }

    // Form tambah layanan
    public function create()
    {
        return view('admin.layanan-ppf.create');
    }

    // Menyimpan layanan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'jenis_kendaraan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'durasi' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'garansi' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');

            $namaFile = time() . '_' . uniqid() . '.' .
                $file->getClientOriginalExtension();

            $file->move(public_path('images/ppf'), $namaFile);

            $validated['gambar'] = 'images/ppf/' . $namaFile;
        }

        LayananPpf::create($validated);

        return redirect()
            ->route('admin.layanan-ppf.index')
            ->with('success', 'Layanan PPF berhasil ditambahkan!');
    }

    // Form edit layanan
    public function edit(LayananPpf $layanan_ppf)
    {
        return view('admin.layanan-ppf.edit', [
            'layanan' => $layanan_ppf
        ]);
    }

    // Memperbarui layanan
    public function update(Request $request, LayananPpf $layanan_ppf)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'jenis_kendaraan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'durasi' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'garansi' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');

            $namaFile = time() . '_' . uniqid() . '.' .
                $file->getClientOriginalExtension();

            $file->move(public_path('images/ppf'), $namaFile);

            $validated['gambar'] = 'images/ppf/' . $namaFile;
        } else {
            unset($validated['gambar']);
        }

        $layanan_ppf->update($validated);

        return redirect()
            ->route('admin.layanan-ppf.index')
            ->with('success', 'Layanan PPF berhasil diperbarui!');
    }

    // Menghapus layanan
    public function destroy(LayananPpf $layanan_ppf)
    {
        // Data layanan dihapus, file gambar tetap disimpan.
        $layanan_ppf->delete();

        return redirect()
            ->route('admin.layanan-ppf.index')
            ->with('success', 'Layanan PPF berhasil dihapus!');
    }

    // Export laporan PDF
    public function laporanPdf()
    {
        $layanans = LayananPpf::latest()->get();

        $pdf = Pdf::loadView(
            'admin.layanan-ppf.pdf',
            compact('layanans')
        )->setPaper('a4', 'landscape');

        return $pdf->download('laporan-layanan-ppf-wrapstation.pdf');
    }
}
