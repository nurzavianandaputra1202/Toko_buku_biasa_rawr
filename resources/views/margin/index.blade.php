@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    {{-- Header Bar: Judul di Kiri, Filter & Tombol Tambah di Kanan --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h3 class="mb-0 fw-semibold">Data Margin Penjualan</h3>

        <div class="d-flex align-items-center gap-2">
            {{-- Group Tombol Filter Status (Filter langsung di halaman) --}}
            <div class="btn-group" role="group" aria-label="Filter Status">
                <button type="button" id="btnFilterSemua" class="btn btn-sm btn-dark" onclick="filterMargin('semua')">
                    Semua
                </button>
                <button type="button" id="btnFilterAktif" class="btn btn-sm btn-outline-secondary bg-white text-success" onclick="filterMargin('aktif')">
                    Aktif
                </button>
                <button type="button" id="btnFilterNonaktif" class="btn btn-sm btn-outline-secondary bg-white text-secondary" onclick="filterMargin('nonaktif')">
                    Non Aktif
                </button>
            </div>

            {{-- Tombol Tambah Margin --}}
            <button type="button"
                    class="btn btn-primary btn-sm px-3"
                    data-bs-toggle="modal"
                    data-bs-target="#modalMargin"
                    onclick="bukaModalTambah()">
                + Tambah Margin
            </button>
        </div>
    </div>

    {{-- Card Utama & Tabel --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Margin</th>
                            <th>Persen</th>
                            <th>Dibuat Oleh</th>
                            <th>Tanggal Dibuat</th>
                            <th>Terakhir Diubah</th>
                            <th>Status</th>
                            <th style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($margins as $m)
                            <tr class="baris-margin" data-status="{{ $m->status == 1 ? 'aktif' : 'nonaktif' }}">
                                <td>{{ $m->idmargin_penjualan }}</td>
                                <td>{{ $m->persen }}%</td>
                                <td>{{ $m->nama }}</td>
                                <td>{{ $m->created_at }}</td>
                                <td>{{ $m->update_at }}</td>
                                <td>
                                    @if ($m->status == 1)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Non Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button"
                                            class="btn btn-warning btn-sm fw-semibold"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalMargin"
                                            onclick="bukaModalEdit('{{ $m->persen }}', '{{ $m->iduser }}')">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Tidak ada data margin penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah / Edit Margin --}}
<div class="modal fade" id="modalMargin" tabindex="-1" aria-labelledby="modalMarginLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('margin.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalMarginLabel">Tambah Margin Penjualan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="inputPersen" class="form-label fw-semibold">Persentase Margin (%)</label>
                    <div class="input-group">
                        <input type="number"
                               step="0.01"
                               min="0"
                               max="100"
                               name="persen"
                               id="inputPersen"
                               class="form-control"
                               placeholder="Contoh: 15.5"
                               required>
                        <span class="input-group-text">%</span>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="inputUser" class="form-label fw-semibold">User Pembuat</label>
                    <select name="iduser" id="inputUser" class="form-select" required>
                        <option value="" disabled selected>-- Pilih User --</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->iduser }}">{{ $u->username }} (ID: {{ $u->iduser }})</option>
                        @endforeach
                    </select>
                </div>

                <small class="text-muted d-block mt-2">
                    * Menyimpan data akan otomatis menonaktifkan margin lama dan mengaktifkan margin baru ini.
                </small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function filterMargin(status) {
        // Filter baris tabel langsung di browser tanpa ubah controller
        document.querySelectorAll('.baris-margin').forEach(function (row) {
            if (status === 'semua' || row.dataset.status === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        // Update tampilan tombol aktif
        const btnSemua = document.getElementById('btnFilterSemua');
        const btnAktif = document.getElementById('btnFilterAktif');
        const btnNonaktif = document.getElementById('btnFilterNonaktif');

        btnSemua.className = status === 'semua' ? 'btn btn-sm btn-dark' : 'btn btn-sm btn-outline-secondary bg-white text-dark';
        btnAktif.className = status === 'aktif' ? 'btn btn-sm btn-dark' : 'btn btn-sm btn-outline-secondary bg-white text-success';
        btnNonaktif.className = status === 'nonaktif' ? 'btn btn-sm btn-dark' : 'btn btn-sm btn-outline-secondary bg-white text-secondary';
    }

    function bukaModalTambah() {
        document.getElementById('modalMarginLabel').innerText = 'Tambah Margin Penjualan';
        document.getElementById('inputPersen').value = '';
        document.getElementById('inputUser').value = '';
    }

    function bukaModalEdit(persen, iduser) {
        document.getElementById('modalMarginLabel').innerText = 'Perbarui Margin Penjualan';
        document.getElementById('inputPersen').value = persen;
        document.getElementById('inputUser').value = iduser;
    }
</script>
@endsection