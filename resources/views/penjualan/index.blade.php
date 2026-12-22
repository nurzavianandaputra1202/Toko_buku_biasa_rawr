@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    {{-- Header Bar --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h3 class="mb-0 fw-semibold">Data Penjualan</h3>

        <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm px-3">
            + Tambah Penjualan
        </a>
    </div>

    {{-- Card Utama & Tabel dari v_penjualan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Waktu</th>
                            <th>Kasir</th>
                            <th>Margin</th>
                            <th>Total Barang</th>
                            <th>Subtotal</th>
                            <th>PPN</th>
                            <th>Total</th>
                            <th style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualan as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->waktu }}</td>
                                <td>{{ $p->kasir }}</td>
                                <td>{{ $p->margin_persen ?? 0 }}%</td>
                                <td>{{ $p->total_barang }}</td>
                                <td>Rp {{ number_format($p->subtotal, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($p->ppn, 0, ',', '.') }}</td>
                                <td class="fw-bold">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('penjualan.show', $p->id) }}"
                                       class="btn btn-info btn-sm text-white fw-semibold">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada data transaksi penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection