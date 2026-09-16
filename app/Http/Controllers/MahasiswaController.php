<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //
    public function index()
    {
        $mahasiswa = [
            'Nim' => '251011700278',
            'Nama' => 'Dhika Adi Nugroho',
            'Prodi' => 'Sistem Informasi',
            'Kampus' => 'Universitas Pamulang',
            'Email' => 'dhikaadinugroho12@gmail.com',
            'Status' => 'Aktif',
        ];
        
        return view('mahasiswa', compact('mahasiswa'));
    }
}
