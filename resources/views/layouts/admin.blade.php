<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Wrapstation')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-body">

    <div class="admin-wrapper">

        <aside class="admin-sidebar">

            <div class="admin-brand">
                <h4>WRAPSTATION</h4>
                <small>ADMIN PANEL</small>
            </div>

            <div class="admin-menu">

                <p class="menu-heading">MENU UTAMA</p>

                <a href="{{ route('admin.dashboard') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <p class="menu-heading mt-4">PENGELOLAAN DATA</p>

                <a href="{{ route('admin.artikel.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                    Artikel
                </a>

                <a href="{{ route('admin.profil-perusahaan.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.profil-perusahaan.*') ? 'active' : '' }}">
                    Profil Perusahaan
                </a>

                <a href="{{ route('admin.layanan-ppf.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.layanan-ppf.*') ? 'active' : '' }}">
                    Layanan PPF
                </a>

                <a href="{{ route('admin.galeri.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                    Galeri
                </a>

            </div>

            <div class="admin-sidebar-bottom">

                <a href="{{ url('/') }}" target="_blank" class="website-link">
                    Lihat Website
                </a>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="admin-logout">
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <main class="admin-main">

            <header class="admin-topbar">

                <div>
                    <h5 class="mb-0">
                        @yield('page-title', 'Dashboard')
                    </h5>

                    <small class="text-muted">
                        Administrator Wrapstation
                    </small>
                </div>

                <div class="admin-user">
                    {{ Auth::user()->name }}
                </div>

            </header>

            <section class="admin-content">
                @yield('content')
            </section>

        </main>

    </div>

</body>

</html>
