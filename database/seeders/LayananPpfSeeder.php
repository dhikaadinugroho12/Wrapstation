<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LayananPpf;

class LayananPpfSeeder extends Seeder
{
    public function run(): void
    {
        LayananPpf::create([
            'nama_layanan' => 'Full Body PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'Full body PPF installation to protect the entire vehicle surface from scratches, stone chips, and daily wear.',
            'durasi' => '3 - 4 Days',
            'harga' => 25000000,
            'gambar' => 'images/ppf/Full-Body.jpg',
            'garansi' => '5 Years',
            'status' => true,
        ]);

        LayananPpf::create([
            'nama_layanan' => 'Door PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'PPF installation to protect the vehicle door from scratches and daily wear.',
            'durasi' => '1 Day',
            'harga' => 4000000,
            'gambar' => 'images/ppf/Door.jpg',
            'garansi' => '5 Years',
            'status' => true,
        ]);

        LayananPpf::create([
            'nama_layanan' => 'Side Mirror PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'PPF installation to protect the side mirror from scratches and minor impacts.',
            'durasi' => '1 Day',
            'harga' => 1500000,
            'gambar' => 'images/ppf/Side-Mirror.jpg',
            'garansi' => '5 Years',
            'status' => true,
        ]);

        LayananPpf::create([
            'nama_layanan' => 'Hood PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'PPF installation to protect the hood from stone chips, scratches, and daily use.',
            'durasi' => '1 Day',
            'harga' => 4500000,
            'gambar' => 'images/ppf/Hood.jpg',
            'garansi' => '5 Years',
            'status' => true,
        ]);

        LayananPpf::create([
            'nama_layanan' => 'Trunk PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'PPF installation to protect the trunk area from scratches and daily wear.',
            'durasi' => '1 Day',
            'harga' => 3500000,
            'gambar' => 'images/ppf/Trunk.jpg',
            'garansi' => '5 Years',
            'status' => true,
        ]);

        LayananPpf::create([
            'nama_layanan' => 'Fender PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'PPF installation to protect the fender from scratches and stone chips.',
            'durasi' => '1 Day',
            'harga' => 3500000,
            'gambar' => 'images/ppf/Fender.jpg',
            'garansi' => '5 Years',
            'status' => true,
        ]);

        LayananPpf::create([
            'nama_layanan' => 'Front Bumper PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'PPF installation to protect the front bumper from scratches and stone chips.',
            'durasi' => '1 Day',
            'harga' => 4000000,
            'gambar' => 'images/ppf/Front-Bumper.jpg',
            'garansi' => '5 Years',
            'status' => true,
        ]);

        LayananPpf::create([
            'nama_layanan' => 'Rear Bumper PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'PPF installation to protect the rear bumper from scratches and minor impacts.',
            'durasi' => '1 Day',
            'harga' => 4000000,
            'gambar' => 'images/ppf/Rear-Bumper.jpg',
            'garansi' => '5 Years',
            'status' => true,
        ]);

        LayananPpf::create([
            'nama_layanan' => 'Interior PPF',
            'jenis_kendaraan' => 'Car',
            'deskripsi' => 'PPF installation to protect interior surfaces from scratches and daily wear.',
            'durasi' => '1 - 2 Days',
            'harga' => 3500000,
            'gambar' => 'images/ppf/Interior.jpg',
            'garansi' => '3 Years',
            'status' => true,
        ]);
    }
}   