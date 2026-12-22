@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h3 class="mb-1">Dashboard Inventori</h3>
        <p class="text-muted mb-0">Ringkasan data master, pengadaan, penerimaan, dan penjualan Toko Buku Saya</p>
    </div>

    <!-- Baris 1: Kartu KPI Utama (4 Kolom Sejajar) -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-start border-primary border-4">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Barang Aktif</div>
                    <h2 class="my-2 fw-bold">{{ number_format($barangAktif, 0, ',', '.') }}</h2>
                    <a href="{{ route('barang.index') }}" class="text-decoration-none small">Lihat Barang &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-start border-success border-4">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Vendor Aktif</div>
                    <h2 class="my-2 fw-bold">{{ number_format($vendorAktif, 0, ',', '.') }}</h2>
                    <a href="{{ route('vendor.index') }}" class="text-decoration-none small">Lihat Vendor &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-start border-warning border-4">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">Pengadaan Berjalan</div>
                    <h2 class="my-2 fw-bold">{{ number_format($pengadaanProses, 0, ',', '.') }}</h2>
                    <small class="text-muted">Selesai: {{ $pengadaanSelesai }} transaksi</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm h-100 border-start border-info border-4">
                <div class="card-body">
                    <div class="text-muted small fw-semibold text-uppercase">User Terdaftar</div>
                    <h2 class="my-2 fw-bold">{{ number_format($totalUser, 0, ',', '.') }}</h2>
                    <a href="{{ route('user.index') }}" class="text-decoration-none small">Lihat User &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 2: Kartu Ringkasan Penerimaan & Penjualan -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Total Penerimaan</div>
                        <h3 class="my-1 fw-bold text-primary">{{ number_format($totalPenerimaan, 0, ',', '.') }}</h3>
                        <small class="text-muted">Transaksi penerimaan barang tercatat</small>
                    </div>
                    <a href="{{ route('penerimaan.index') }}" class="btn btn-sm btn-outline-primary">Buka Penerimaan</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Total Penjualan</div>
                        <h3 class="my-1 fw-bold text-success">{{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
                        <small class="text-muted">Transaksi penjualan tercatat</small>
                    </div>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-sm btn-outline-success">Buka Penjualan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel 1: 5 Pengadaan Terbaru -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">5 Pengadaan Terbaru</h5>
            <a href="{{ route('pengadaan.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Waktu</th>
                            <th>Vendor</th>
                            <th>Dibuat Oleh</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengadaanTerbaru as $pg)
                            <tr>
                                <td class="fw-semibold">{{ $pg->id }}</td>
                                <td>{{ $pg->waktu }}</td>
                                <td>{{ $pg->vendor }}</td>
                                <td>{{ $pg->dibuat_oleh }}</td>
                                <td>
                                    @php
                                        $badgePg = match ($pg->status_pengadaan) {
                                            'Proses'            => 'bg-warning text-dark',
                                            'Diterima sebagian' => 'bg-info text-dark',
                                            'Selesai'           => 'bg-success',
                                            'Ditutup'           => 'bg-secondary',
                                            'Batal'             => 'bg-danger',
                                            default             => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgePg }}">{{ $pg->status_pengadaan }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('pengadaan.show', $pg->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data pengadaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel 2: 5 Penerimaan Terbaru -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">5 Penerimaan Terbaru</h5>
            <a href="{{ route('penerimaan.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Waktu</th>
                            <th>ID Pengadaan</th>
                            <th>Vendor</th>
                            <th>Penerima</th>
                            <th>Total Jumlah</th>
                            <th>Total Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penerimaanTerbaru as $pn)
                            <tr>
                                <td class="fw-semibold">{{ $pn->id }}</td>
                                <td>{{ $pn->waktu }}</td>
                                <td>#{{ $pn->idpengadaan }}</td>
                                <td>{{ $pn->vendor }}</td>
                                <td>{{ $pn->penerima }}</td>
                                <td>{{ number_format($pn->total_jumlah, 0, ',', '.') }} barang</td>
                                <td>Rp {{ number_format($pn->total_nilai, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('penerimaan.show', $pn->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada data penerimaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection