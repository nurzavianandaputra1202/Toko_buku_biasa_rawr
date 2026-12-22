@extends('layouts.app')

@section('title', 'Detail Penerimaan')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="mb-0">Detail Penerimaan {{ $header->id }}</h3>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width: 150px;">ID Penerimaan</th>
                            <td>: {{ $header->id }}</td>
                        </tr>
                        <tr>
                            <th>ID Pengadaan</th>
                            <td>: {{ $header->idpengadaan }}</td>
                        </tr>
                        <tr>
                            <th>Vendor</th>
                            <td>: {{ $header->vendor }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <th style="width: 150px;">Waktu Terima</th>
                            <td>: {{ $header->waktu }}</td>
                        </tr>
                        <tr>
                            <th>Penerima</th>
                            <td>: {{ $header->penerima }}</td>
                        </tr>
                        <tr>
                            <th>Status Pengadaan</th>
                            <td>:
                                @php
                                    $badge = match ($header->status_pengadaan) {
                                        'Proses'            => 'bg-warning text-dark',
                                        'Diterima sebagian' => 'bg-info text-dark',
                                        'Selesai'           => 'bg-success',
                                        'Ditutup'           => 'bg-secondary',
                                        'Batal'             => 'bg-danger',
                                        default             => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $header->status_pengadaan }}</span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Rincian Barang Diterima</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Satuan</th>
                            <th class="text-end">Jumlah Terima</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Sub Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($detail as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->nama_satuan ?? '-' }}</td>
                                <td class="text-end">{{ number_format($item->jumlah_terima, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->harga_satuan_terima, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->sub_total_terima, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Rincian barang tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="3" class="text-end">Total</td>
                            <td class="text-end">{{ number_format($header->total_jumlah, 0, ',', '.') }}</td>
                            <td></td>
                            <td class="text-end text-primary">Rp {{ number_format($header->total_nilai, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection