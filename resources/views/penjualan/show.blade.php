@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    {{-- Header Bar --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 fw-semibold">Detail Penjualan #{{ $penjualan->id }}</h3>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm px-3">
            &larr; Kembali
        </a>
    </div>

    {{-- Informasi Header Transaksi (dari v_penjualan) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="text-muted small">ID Penjualan</div>
                    <div class="fw-bold">#{{ $penjualan->id }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Waktu Transaksi</div>
                    <div class="fw-semibold">{{ $penjualan->waktu }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Kasir</div>
                    <div class="fw-semibold">{{ $penjualan->kasir }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Margin Diterapkan</div>
                    <div class="fw-semibold">{{ $penjualan->margin_persen ?? 0 }}%</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Rincian Barang (dari v_detail_penjualan) --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>ID Barang</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($details as $i => $d)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $d->idbarang }}</td>
                                <td>{{ $d->nama_barang }}</td>
                                <td>{{ $d->nama_satuan ?? '-' }}</td>
                                <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td class="fw-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Tidak ada rincian barang untuk transaksi ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Ringkasan Total (dari v_penjualan) --}}
            <div class="row justify-content-end mt-4">
                <div class="col-md-4">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Total Barang:</td>
                            <td class="text-end fw-semibold">{{ $penjualan->total_barang }} item</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Subtotal:</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">PPN:</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="fs-5 fw-bold">Total Akhir:</td>
                            <td class="text-end fs-5 fw-bold text-primary">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection