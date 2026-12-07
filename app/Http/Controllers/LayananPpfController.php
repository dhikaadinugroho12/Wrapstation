<?php

namespace App\Http\Controllers;

use App\Models\LayananPpf;
use Illuminate\Http\Request;

class LayananPpfController extends Controller
{
    // Menampilkan layanan PPF dengan pencarian dan pagination
    public function index(Request $request)
    {
        $search = $request->input('search');

        $layanan = LayananPpf::where('status', 1)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_layanan', 'like', "%{$search}%")
                        ->orWhere('jenis_kendaraan', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('layananppf.layanan-ppf', compact('layanan', 'search'));
    }

    // Menampilkan detail satu layanan PPF
    public function show(LayananPpf $layanan_ppf)
    {
        // Hanya layanan yang tersedia yang bisa dilihat
        abort_unless($layanan_ppf->status, 404);

        return view('layananppf.detail', [
            'layanan' => $layanan_ppf
        ]);
    }
}
