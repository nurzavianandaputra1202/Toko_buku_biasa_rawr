@extends('layouts.app')

@section('title', 'Riwayat Penerimaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Riwayat Penerimaan</h3>
    <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

@forelse ($riwayat as $idpengadaan => $p)
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>Pengadaan #{{ $idpengadaan }}</strong> - {{ $p['info']->vendor }}
            </div>
            <span class="badge text-bg-{{ $p['info']->status_pengadaan === 'Selesai' ? 'success' : 'secondary' }}">
                {{ $p['info']->status_pengadaan }}
            </span>
        </div>

        <div class="card-body">
            @foreach ($p['kiriman'] as $idpenerimaan => $rows)
                <div class="mb-3">
                    <div class="fw-semibold mb-1">
                        Penerimaan #{{ $idpenerimaan }}
                        <span class="text-muted fw-normal">
                            - {{ $rows[0]->waktu_terima }}, diterima oleh {{ $rows[0]->penerima }}
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $r)
                                    <tr>
                                        <td>{{ $r->nama_barang }}</td>
                                        <td class="text-end">{{ $r->jumlah_terima }}</td>
                                        <td class="text-end">Rp {{ number_format($r->harga_satuan_terima, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($r->sub_total_terima, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card-footer text-end">
            Total nilai barang diterima:
            <strong>Rp {{ number_format($p['total'], 0, ',', '.') }}</strong>
        </div>
    </div>
@empty
    <div class="card shadow-sm p-4 text-center text-muted">
        Belum ada pengadaan yang selesai diterima.
    </div>
@endforelse
@endsection