@extends('layouts.app')

@section('title', 'Data Satuan')

@section('content')
<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h3 class="mb-0">Data Satuan</h3>

    <div class="d-flex align-items-center gap-2">
        <div class="btn-group" role="group">
            <a href="{{ route('satuan.index') }}"
               class="btn btn-sm {{ empty($status) ? 'btn-dark' : 'btn-outline-dark' }}">
                Semua
            </a>
            <a href="{{ route('satuan.index', ['status' => 'aktif']) }}"
               class="btn btn-sm {{ ($status ?? '') === 'aktif' ? 'btn-success' : 'btn-outline-success' }}">
                Aktif
            </a>
            <a href="{{ route('satuan.index', ['status' => 'non aktif']) }}"
               class="btn btn-sm {{ ($status ?? '') === 'non aktif' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                Non Aktif
            </a>
        </div>

        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            + Tambah Satuan
        </button>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID Satuan</th>
                        <th>Nama Satuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr>
                            <td>{{ $item->{"no satuan"} }}</td>
                            <td>{{ $item->{"nama satuan"} }}</td>
                            <td>
                                @if ($item->status == 'aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Non Aktif</span>
                                @endif
                            </td>
                            <td>
                                <button type="button"
                                    class="btn btn-sm btn-warning btn-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdit"
                                    data-id="{{ $item->{"no satuan"} }}"
                                    data-nama="{{ $item->{"nama satuan"} }}"
                                    data-status="{{ $item->status == 'aktif' ? '1' : '0' }}">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Data satuan belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('satuan.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Satuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Satuan</label>
                    <input type="text" name="nama_satuan" maxlength="45" class="form-control" placeholder="Contoh: pcs, lusin, set, dos, pack" required>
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

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formEdit" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Satuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Satuan</label>
                    <input type="text" name="nama_satuan" id="edit_nama_satuan" maxlength="45" class="form-control" required>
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
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            document.getElementById('edit_nama_satuan').value = this.dataset.nama;
            document.getElementById('edit_status').value = this.dataset.status;
            document.getElementById('formEdit').action = '/satuan/' + id;
        });
    });
</script>
@endpush