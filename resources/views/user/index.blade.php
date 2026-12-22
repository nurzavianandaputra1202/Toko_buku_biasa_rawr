@extends('layouts.app')

@section('title', 'Data User')

@section('content')
<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data User</h3>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        + Tambah User
    </button>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 12%;">No User</th>
                    <th>Nama Pengguna</th>
                    <th>Nama Jabatan</th>
                    <th style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    @php
                        $roleObj = collect($role)->firstWhere('nama_role', $item->{'nama_jabatan'});
                        $idRoleSaatIni = $roleObj ? $roleObj->idrole : '';
                    @endphp
                    <tr>
                        <td>{{ $item->{'no_user'} }}</td>
                        <td>{{ $item->{'nama_pengguna'} }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $item->{'nama_jabatan'} }}</span>
                        </td>
                        <td>
                            <button type="button"
                                class="btn btn-sm btn-warning btn-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEdit"
                                data-id="{{ $item->{'no_user'} }}"
                                data-username="{{ $item->{'nama_pengguna'} }}"
                                data-idrole="{{ $idRoleSaatIni }}">
                                Edit
                            </button>

                            <form action="{{ route('user.destroy', $item->{'no_user'}) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Data user belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('user.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jabatan (Role)</label>
                    <select name="idrole" class="form-select" required>
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach ($role as $r)
                            <option value="{{ $r->idrole }}">{{ $r->nama_role }}</option>
                        @endforeach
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

<!-- Modal Edit User -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formEdit" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" id="edit_username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Jabatan (Role)</label>
                    <select name="idrole" id="edit_idrole" class="form-select" required>
                        @foreach ($role as $r)
                            <option value="{{ $r->idrole }}">{{ $r->nama_role }}</option>
                        @endforeach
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
            document.getElementById('edit_username').value = this.dataset.username;
            document.getElementById('edit_idrole').value   = this.dataset.idrole;
            document.getElementById('formEdit').action     = '/user/' + this.dataset.id;
        });
    });
</script>
@endpush