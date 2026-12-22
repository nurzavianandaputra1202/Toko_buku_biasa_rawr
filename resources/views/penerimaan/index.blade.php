@extends('layouts.app')

@section('title', 'Data Penerimaan')

@section('content')
<div class="container py-4">
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Penerimaan</h3>
</div>

<div class="card shadow-sm p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID Pengadaan</th>
                    <th>Waktu</th>
                    <th>Vendor</th>
                    <th>Dibuat Oleh</th>
                    <th style="min-width: 180px;">Progres</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($antrean as $a)
                    @php
                        $persen = $a->total_dipesan > 0
                            ? min(100, round($a->total_diterima / $a->total_dipesan * 100))
                            : 0;
                        $warna = ['Proses' => 'warning', 'Diterima sebagian' => 'info'];
                    @endphp
                    <tr>
                        <td>{{ $a->id }}</td>
                        <td>{{ $a->waktu }}</td>
                        <td>{{ $a->vendor }}</td>
                        <td>{{ $a->dibuat_oleh }}</td>
                        <td>
                            <div class="progress mb-1" role="progressbar" aria-label="Progres penerimaan"
                                 aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $persen }}%"></div>
                            </div>
                            <small>{{ $a->total_diterima }} dari {{ $a->total_dipesan }} barang</small>
                        </td>
                        <td>
                            <span class="badge text-bg-{{ $warna[$a->status_penerimaan] ?? 'secondary' }}">
                                {{ $a->status_penerimaan }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('penerimaan.create', $a->id) }}" class="btn btn-sm btn-primary">Terima barang</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada pengadaan yang menunggu barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
{{-- Tabel Atas (Antrean Pengadaan) sudah ada di atas sini --}}

    <!-- Bagian Bawah: Daftar Penerimaan dari v_penerimaan -->
    <div class="d-flex justify-content-between align-items-center mt-5 mb-3 flex-wrap gap-2">
        <h4 class="mb-0">Daftar Penerimaan</h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Penerimaan</th>
                            <th>Waktu</th>
                            <th>ID Pengadaan</th>
                            <th>Vendor</th>
                            <th>Penerima</th>
                            <th>Total Jumlah</th>
                            <th>Total Nilai</th>
                            <th>Status Pengadaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penerimaan as $pn)
                            <tr>
                                <td>{{ $pn->id }}</td>
                                <td>{{ $pn->waktu }}</td>
                                <td>{{ $pn->idpengadaan }}</td>
                                <td>{{ $pn->vendor }}</td>
                                <td>{{ $pn->penerima }}</td>
                                <td>{{ number_format($pn->total_jumlah, 0, ',', '.') }} barang</td>
                                <td>Rp {{ number_format($pn->total_nilai, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $badge = match ($pn->status_pengadaan) {
                                            'Proses'            => 'bg-warning text-dark',
                                            'Diterima sebagian' => 'bg-info text-dark',
                                            'Selesai'           => 'bg-success',
                                            'Ditutup'           => 'bg-secondary',
                                            'Batal'             => 'bg-danger',
                                            default             => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badge }}">{{ $pn->status_pengadaan }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('penerimaan.show', $pn->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">Belum ada data penerimaan barang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Penerimaan (mengambil data dari v_detail_penerimaan) -->
<div class="modal fade" id="modalDetailPenerimaan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Penerimaan <span id="det_id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 small text-muted">
                    <div class="col-md-6">
                        <div><strong>ID Pengadaan:</strong> <span id="det_pengadaan"></span></div>
                        <div><strong>Vendor:</strong> <span id="det_vendor"></span></div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div><strong>Waktu Terima:</strong> <span id="det_waktu"></span></div>
                        <div><strong>Penerima:</strong> <span id="det_penerima"></span></div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Satuan</th>
                                <th class="text-end">Jumlah Terima</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyDetailPenerimaan">
                            <tr>
                                <td colspan="6" class="text-center">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const formatRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    document.querySelectorAll('.btn-detail-penerimaan').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            document.getElementById('det_id').textContent        = id;
            document.getElementById('det_pengadaan').textContent = this.dataset.pengadaan;
            document.getElementById('det_vendor').textContent    = this.dataset.vendor;
            document.getElementById('det_waktu').textContent     = this.dataset.waktu;
            document.getElementById('det_penerima').textContent  = this.dataset.penerima;

            const tbody = document.getElementById('tbodyDetailPenerimaan');
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Memuat data...</td></tr>';

            fetch('/penerimaan/' + id, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(res => {
                if (!res.detail || res.detail.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Tidak ada rincian barang.</td></tr>';
                    return;
                }

                tbody.innerHTML = res.detail.map((item, idx) => `
                    <tr>
                        <td>${idx + 1}</td>
                        <td>${item.nama_barang}</td>
                        <td>${item.nama_satuan ?? '-'}</td>
                        <td class="text-end">${Number(item.jumlah_terima).toLocaleString('id-ID')}</td>
                        <td class="text-end">${formatRp(item.harga_satuan_terima)}</td>
                        <td class="text-end fw-semibold">${formatRp(item.sub_total_terima)}</td>
                    </tr>
                `).join('');
            })
            .catch(() => {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Gagal memuat detail penerimaan.</td></tr>';
            });
        });
    });
</script>
@endpush
@endsection