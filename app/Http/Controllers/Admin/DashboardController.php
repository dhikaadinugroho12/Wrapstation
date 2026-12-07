<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananPpf;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahLayanan = LayananPpf::count();

        return view('admin.dashboard', compact('jumlahLayanan'));
    }
}
