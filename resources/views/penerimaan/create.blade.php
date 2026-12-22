@extends('layouts.app')

@section('title', 'Terima Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h3 class="mb-0">Terima Barang</h3>
    <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow-sm p-4 mb-3">
    <div class="row">
        <div class="col-md-3"><strong>Pengadaan:</strong> #{{ $pengadaan->id }}</div>
        <div class="col-md-5"><strong>Vendor:</strong> {{ $pengadaan->vendor }}</div>
        <div class="col-md-4"><strong>Status:</strong> {{ $pengadaan->status_penerimaan }}</div>
    </div>
</div>

<form action="{{ route('penerimaan.store', $pengadaan->id) }}" method="POST" class="card shadow-sm p-4">
    @csrf

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label">Diterima oleh</label>
            <select name="iduser" class="form-select" required>
                <option value="">-- Pilih User --</option>
                @foreach ($user as $u)
                    <option value="{{ $u->iduser }}" {{ old('user_iduser') == $u->iduser ? 'selected' : '' }}>
                        {{ $u->username }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <h5 class="mb-2">Barang yang diterima</h5>
    <p class="text-muted small">Isi jumlah pada barang yang datang. Barang yang tidak datang cukup dibiarkan 0.</p>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Barang</th>
                    <th class="text-end">Dipesan</th>
                    <th class="text-end">Sudah diterima</th>
                    <th class="text-end">Sisa</th>
                    <th style="width: 15%;">Jumlah diterima</th>
                    <th style="width: 20%;">Harga terima</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($barang as $b)
                <tr>
                    <td>
                        {{ $b->nama_barang }} @if ($b->nama_satuan) ({{ $b->nama_satuan }}) @endif
                        <input type="hidden" name="idbarang[]" value="{{ $b->idbarang }}">
                    </td>
                    <td class="text-end">{{ $b->dipesan }}</td>
                    <td class="text-end">{{ $b->diterima }}</td>
                    <td class="text-end fw-bold">{{ $b->sisa }}</td>
                    <td>
                        <input type="number" name="jumlah[]" class="form-control"
                               min="0" max="{{ $b->sisa }}"
                               value="{{ old('jumlah.' . $loop->index, 0) }}">
                    </td>
                    <td>
                        <input type="number" name="harga[]" class="form-control"
                               min="0" value="{{ old('harga.' . $loop->index, $b->harga_pesanan) }}">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-primary">Simpan Penerimaan</button>
    </div>
</form>
@endsection