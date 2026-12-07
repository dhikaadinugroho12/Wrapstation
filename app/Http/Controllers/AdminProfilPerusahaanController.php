<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;

class AdminProfilPerusahaanController extends Controller
{
    // Menampilkan daftar profil perusahaan
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = (int) $request->input('per_page', 5);

        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        $profil = ProfilPerusahaan::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.profil-perusahaan.index', compact(
            'profil',
            'search',
            'perPage'
        ));
    }

    // Menampilkan form tambah profil
    public function create()
    {
        return view('admin.profil-perusahaan.create');
    }

    // Menyimpan profil perusahaan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'bidang_usaha' => 'nullable|string',
            'keunggulan' => 'nullable|string',
            'komitmen' => 'nullable|string',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('images/profil'), $namaFile);

            $validated['logo'] = 'images/profil/' . $namaFile;
        }

        ProfilPerusahaan::create($validated);

        return redirect()->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan!');
    }

    // Menampilkan detail profil
    public function show(string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        return view('admin.profil-perusahaan.show', compact('profil'));
    }

    // Menampilkan form edit profil
    public function edit(string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        return view('admin.profil-perusahaan.edit', compact('profil'));
    }

    // Memperbarui profil perusahaan
    public function update(Request $request, string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'bidang_usaha' => 'nullable|string',
            'keunggulan' => 'nullable|string',
            'komitmen' => 'nullable|string',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('images/profil'), $namaFile);

            $validated['logo'] = 'images/profil/' . $namaFile;
        } else {
            unset($validated['logo']);
        }

        $profil->update($validated);

        return redirect()->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui!');
    }

    // Menghapus profil perusahaan
    public function destroy(string $id)
    {
        $profil = ProfilPerusahaan::findOrFail($id);

        $profil->delete();

        return redirect()->route('admin.profil-perusahaan.index')
            ->with('success', 'Profil perusahaan berhasil dihapus!');
    }
}
