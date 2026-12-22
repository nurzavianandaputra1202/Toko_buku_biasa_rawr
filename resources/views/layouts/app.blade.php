<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') | Inventori UTS PBD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 240px;
            --sidebar-bg: #212529;      /* sama dengan header tabel yang sudah dipakai */
            --sidebar-text: #adb5bd;
            --sidebar-active: #0d6efd;
        }

        body { background: #f4f6f8; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            overflow-y: auto;
            z-index: 1040;
            transition: transform .2s ease;
        }
        .sidebar .brand {
            padding: 1.25rem 1.25rem 1rem;
            color: #fff;
            font-weight: 600;
            font-size: 1.05rem;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }
        .sidebar .brand small {
            display: block;
            font-weight: 400;
            color: var(--sidebar-text);
            font-size: .8rem;
        }
        .sidebar .group-title {
            padding: 1rem 1.25rem .35rem;
            color: #6c757d;
            font-size: .8rem;
        }
        .sidebar .nav-link {
            color: var(--sidebar-text);
            padding: .5rem 1.25rem;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .05); }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(13, 110, 253, .18);
            border-left-color: var(--sidebar-active);
        }
        .sidebar .nav-link.disabled { color: #6c757d; opacity: .7; }
        .sidebar .nav-link:focus-visible { outline: 2px solid #fff; outline-offset: -2px; }

        /* Konten */
        .main { margin-left: var(--sidebar-w); min-height: 100vh; }
        .topbar { display: none; }

        /* Layar kecil: sidebar disembunyikan, dibuka lewat tombol menu */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: none; }
            .main { margin-left: 0; }
            .topbar {
                display: flex;
                align-items: center;
                gap: .75rem;
                padding: .75rem 1rem;
                background: #fff;
                border-bottom: 1px solid #dee2e6;
            }
            .backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .4);
                z-index: 1030;
            }
            .backdrop.show { display: block; }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar { transition: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

@php
    // Daftar menu. Ubah 'ada' menjadi true setelah halamannya selesai dibuat.
    $master = [
        ['path' => 'barang', 'nama' => 'Barang',  'ada' => true],
        ['path' => 'satuan', 'nama' => 'Satuan',  'ada' => true],
        ['path' => 'vendor', 'nama' => 'Vendor',  'ada' => true],
        ['path' => 'margin', 'nama' => 'Margin penjualan', 'ada' => true],
        ['path' => 'role',   'nama' => 'Role',    'ada' => true],
        ['path' => 'user',   'nama' => 'User',    'ada' => true],
    ];
    $transaksi = [
        ['path' => 'pengadaan',  'nama' => 'Pengadaan',  'ada' => true],
        ['path' => 'penerimaan', 'nama' => 'Penerimaan', 'ada' => true],
        ['path' => 'penjualan',  'nama' => 'Penjualan',  'ada' => true],
        ['path' => 'retur',      'nama' => 'Retur',      'ada' => false],
    ];
@endphp

<aside class="sidebar" id="sidebar" aria-label="Menu utama">
    <a href="{{ url('/') }}" class="brand d-block text-decoration-none">
        Inventori
        <small>Toko Buku Saya</small>
    </a>

    <nav class="nav flex-column pb-3">
        <a class="nav-link mt-2 {{ request()->is('/') || request()->is('dashboard*') ? 'active' : '' }}"
           href="{{ url('/') }}"
           @if (request()->is('/') || request()->is('dashboard*')) aria-current="page" @endif>
            Dashboard
        </a>


    <nav class="nav flex-column pb-3">
        <div class="group-title">Data master</div>
        @foreach ($master as $m)
            <a class="nav-link {{ request()->is($m['path'] . '*') ? 'active' : '' }} {{ $m['ada'] ? '' : 'disabled' }}"
               href="{{ $m['ada'] ? url('/' . $m['path']) : '#' }}"
               @if (!$m['ada']) aria-disabled="true" tabindex="-1" @endif
               @if (request()->is($m['path'] . '*')) aria-current="page" @endif>
                {{ $m['nama'] }}
            </a>
        @endforeach

        <div class="group-title">Transaksi</div>
        @foreach ($transaksi as $t)
            <a class="nav-link {{ request()->is($t['path'] . '*') ? 'active' : '' }} {{ $t['ada'] ? '' : 'disabled' }}"
               href="{{ $t['ada'] ? url('/' . $t['path']) : '#' }}"
               @if (!$t['ada']) aria-disabled="true" tabindex="-1" title="Belum tersedia" @endif
               @if (request()->is($t['path'] . '*')) aria-current="page" @endif>
                {{ $t['nama'] }}
            </a>
        @endforeach
    </nav>
</aside>

<div class="backdrop" id="backdrop"></div>

<div class="main">
    <div class="topbar">
        <button type="button" class="btn btn-outline-secondary btn-sm" id="menuToggle"
                aria-controls="sidebar" aria-expanded="false">Menu</button>
        <strong>@yield('title', 'Beranda')</strong>
    </div>

        <main class="container-fluid py-4 px-4">
        {{-- Pesan dari controller: with('success', ...) dan with('error', ...) --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Pesan dari $request->validate(...) --}}
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar  = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');
    const toggle   = document.getElementById('menuToggle');

    function setMenu(open) {
        sidebar.classList.toggle('open', open);
        backdrop.classList.toggle('show', open);
        toggle.setAttribute('aria-expanded', open);
    }

    toggle.addEventListener('click', () => setMenu(!sidebar.classList.contains('open')));
    backdrop.addEventListener('click', () => setMenu(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') setMenu(false); });
</script>
@stack('scripts')
</body>
</html>
