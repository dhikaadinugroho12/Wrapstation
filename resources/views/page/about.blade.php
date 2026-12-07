@extends('layouts.app')

@section('title', 'Profile - Wrapstation')

@section('content')

    <style>
        .profile-hero {
            background: #171717;
            color: white;
            padding: 85px 20px;
            text-align: center;
        }

        .profile-hero h1 {
            font-size: 42px;
            font-weight: 700;
        }

        .profile-section {
            padding: 70px 0;
        }

        .profile-heading {
            font-weight: 700;
            margin-bottom: 20px;
            color: #222;
        }

        .profile-text {
            color: #666;
            line-height: 1.9;
            font-size: 16px;
        }

        .profile-card {
            background: #f7f7f7;
            border-radius: 12px;
            padding: 30px;
            height: 100%;
            transition: 0.3s;
        }

        .profile-card:hover {
            transform: translateY(-5px);
        }

        .profile-card h4 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .profile-logo {
            background: #202020;
            color: white;
            padding: 45px 25px;
            border-radius: 15px;
            text-align: center;
        }

        .profile-logo img {
            max-width: 180px;
            max-height: 130px;
            object-fit: contain;
        }

        .profile-divider {
            width: 65px;
            height: 4px;
            background: #333;
            margin-bottom: 25px;
            border-radius: 5px;
        }

        @media (max-width: 768px) {
            .profile-hero h1 {
                font-size: 30px;
            }

            .profile-section {
                padding: 45px 0;
            }
        }
    </style>

    {{-- HERO SECTION --}}
    <section class="profile-hero">
        <div class="container">
            <p class="text-uppercase mb-2" style="letter-spacing: 3px; color: #bbb;">
                Vehicle Protection & Care
            </p>

            <h1>Profile {{ $profil->nama_perusahaan ?? 'Wrapstation' }}</h1>

            <p class="mt-3 mb-0" style="color: #ccc;">
                Mengenal lebih dekat perusahaan dan layanan perlindungan kendaraan kami.
            </p>
        </div>
    </section>

    {{-- TENTANG KAMI --}}
    <section class="profile-section">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-md-6">
                    <h2 class="profile-heading">Tentang Kami</h2>
                    <div class="profile-divider"></div>

                    <p class="profile-text">
                        {{ $profil->deskripsi ?? 'Wrapstation merupakan perusahaan yang bergerak dalam bidang perlindungan dan perawatan kendaraan.' }}
                    </p>

                    @if ($profil && $profil->bidang_usaha)
                        <h5 class="fw-bold mt-4">Bidang Usaha</h5>
                        <p class="profile-text">
                            {{ $profil->bidang_usaha }}
                        </p>
                    @endif
                </div>

                <div class="col-md-6">
                    <div class="profile-logo">
                        @if ($profil && $profil->logo && file_exists(public_path($profil->logo)))
                            <img src="{{ asset($profil->logo) }}" alt="Logo {{ $profil->nama_perusahaan }}"
                                class="img-fluid mb-3">
                        @else
                            <h2 class="fw-bold">WRAPSTATION</h2>
                        @endif

                        <h5 class="mb-2">
                            {{ $profil->tagline ?? 'Vehicle Protection & Care' }}
                        </h5>

                        <p class="mb-0 text-white-50">
                            Professional Vehicle Protection
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- VISI DAN MISI --}}
    @if ($profil && ($profil->visi || $profil->misi))
        <section class="profile-section bg-light">
            <div class="container">

                <div class="text-center mb-5">
                    <h2 class="profile-heading">Visi dan Misi</h2>
                    <p class="text-muted">
                        Tujuan dan langkah kami dalam memberikan pelayanan terbaik.
                    </p>
                </div>

                <div class="row g-4">

                    @if ($profil->visi)
                        <div class="col-md-6">
                            <div class="profile-card">
                                <h4>Visi Kami</h4>
                                <div class="profile-divider"></div>
                                <p class="profile-text mb-0">
                                    {{ $profil->visi }}
                                </p>
                            </div>
                        </div>
                    @endif

                    @if ($profil->misi)
                        <div class="col-md-6">
                            <div class="profile-card">
                                <h4>Misi Kami</h4>
                                <div class="profile-divider"></div>
                                <p class="profile-text mb-0">
                                    {{ $profil->misi }}
                                </p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </section>
    @endif

    {{-- KEUNGGULAN --}}
    @if ($profil && $profil->keunggulan)
        <section class="profile-section">
            <div class="container">

                <div class="text-center mb-5">
                    <h2 class="profile-heading">Keunggulan Kami</h2>
                    <p class="text-muted">
                        Alasan memilih Wrapstation sebagai mitra perlindungan kendaraan.
                    </p>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="profile-card">
                            <p class="profile-text mb-0">
                                {{ $profil->keunggulan }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    @endif

    {{-- KOMITMEN --}}
    @if ($profil && $profil->komitmen)
        <section class="profile-section bg-light">
            <div class="container">

                <div class="row justify-content-center text-center">
                    <div class="col-lg-9">

                        <h2 class="profile-heading">Komitmen Kami</h2>
                        <div class="profile-divider mx-auto"></div>

                        <p class="profile-text">
                            {{ $profil->komitmen }}
                        </p>

                        <h5 class="fw-bold mt-4">
                            {{ $profil->nama_perusahaan ?? 'Wrapstation' }}
                        </h5>

                        <p class="text-muted mb-0">
                            {{ $profil->tagline ?? 'Vehicle Protection & Care' }}
                        </p>

                    </div>
                </div>

            </div>
        </section>
    @endif

@endsection
