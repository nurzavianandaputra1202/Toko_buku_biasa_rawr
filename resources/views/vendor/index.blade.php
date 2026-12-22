@extends('layouts.app')

@section('title', 'Tambah Pengadaan')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Vendor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h3 class="mb-0">Data Vendor</h3>

        <div class="d-flex align-items-center gap-2">
            <!-- Filter Status -->
            <div class="btn-group" role="group">
                <a href="{{ route('vendor.index') }}"
                   class="btn btn-sm {{ empty($status) ? 'btn-dark' : 'btn-outline-dark' }}">
                    Semua
                </a>
                <a href="{{ route('vendor.index', ['status' => 'aktif']) }}"
                   class="btn btn-sm {{ ($status ?? '') === 'aktif' ? 'btn-success' : 'btn-outline-success' }}">
                    Aktif
                </a>
                <a href="{{ route('vendor.index', ['status' => 'non aktif']) }}"
                   class="btn btn-sm {{ ($status ?? '') === 'non aktif' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                    Non Aktif
                </a>
            </div>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Vendor
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No Vendor</th>
                        <th>Nama Vendor</th>
                        <th>Badan Hukum</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        @php
                            $kodeBadan = match ($item->{'status hukum'}) {
                                'PT' => 'P',
                                'CV' => 'C',
                                'UD' => 'U',
                                default => 'P',
                            };
                            $kodeStatus = strtolower($item->status) === 'aktif' ? '1' : '0';
                        @endphp
                        <tr>
                            <td>{{ $item->{'no vendor'} }}</td>
                            <td>{{ $item->{'nama vendor'} }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ $item->{'status hukum'} }}</span>
                            </td>
                            <td>
                                @if ($kodeStatus === '1')
                                    <span class="badge bg-success">{{ $item->status }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td>
                                <button type="button"
                                    class="btn btn-sm btn-warning btn-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdit"
                                    data-id="{{ $item->{'no vendor'} }}"
                                    data-nama="{{ $item->{'nama vendor'} }}"
                                    data-badan="{{ $kodeBadan }}"
                                    data-status="{{ $kodeStatus }}">
                                    Edit
                                </button>

                                
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Data vendor belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Vendor -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('vendor.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Vendor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Vendor</label>
                    <input type="text" name="nama_vendor" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Badan Hukum</label>
                    <select name="badan_hukum" class="form-select" required>
                        <option value="P">PT (P)</option>
                        <option value="C">CV (C)</option>
                        <option value="U">UD (U)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="1">Aktif</option>
                        <option value="0">Non Aktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Vendor -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formEdit" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Vendor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Vendor</label>
                    <input type="text" name="nama_vendor" id="edit_nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Badan Hukum</label>
                    <select name="badan_hukum" id="edit_badan" class="form-select" required>
                        <option value="P">PT (P)</option>
                        <option value="C">CV (C)</option>
                        <option value="U">UD (U)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" id="edit_status" class="form-select" required>
                        <option value="1">Aktif</option>
                        <option value="0">Non Aktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_nama').value   = this.dataset.nama;
            document.getElementById('edit_badan').value  = this.dataset.badan;
            document.getElementById('edit_status').value = this.dataset.status;
            document.getElementById('formEdit').action   = '/vendor/' + this.dataset.id;
        });
    });
</script>
</body>
</html>
@endsection

@push('scripts')
<script>
    // script halaman, misalnya hitungEstimasi()
</script>
@endpush