@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 fw-semibold">Tambah Transaksi Penjualan</h3>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm px-3">
            &larr; Kembali
        </a>
    </div>

    <form action="{{ route('penjualan.store') }}" method="POST">
        @csrf

        {{-- Header Transaksi --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="iduser" class="form-label fw-semibold">Kasir</label>
                        <select name="iduser" id="iduser" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Kasir --</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->no_user }}">{{ $u->nama_pengguna }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Margin Aktif</label>
                        <input type="text"
                               id="displayMargin"
                               data-persen="{{ $marginAktif->persen ?? 0 }}"
                               class="form-control bg-light"
                               value="{{ $marginAktif ? $marginAktif->persen . '%' : '0% (Belum ada margin aktif)' }}"
                               readonly>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Waktu Transaksi</label>
                        <input type="text" class="form-control bg-light" value="{{ now()->format('Y-m-d H:i') }}" readonly>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Barang --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Daftar Barang</h6>
                <button type="button" class="btn btn-success btn-sm" onclick="tambahBaris()">
                    + Tambah Baris
                </button>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 35%;">Barang</th>
                                <th>Stok</th>
                                <th>Harga Satuan (Rp)</th>
                                <th style="width: 130px;">Jumlah</th>
                                <th>Subtotal (Rp)</th>
                                <th style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="bodyItem">
                            <tr class="baris-item">
                                <td>
                                    <select name="items[0][idbarang]" class="form-select" onchange="pilihBarang(this)" required>
                                        <option value="" disabled selected>-- Pilih Barang --</option>
                                        @foreach ($barangs as $b)
                                            <option value="{{ $b->idbarang }}"
                                                data-harga="{{ $b->harga_jual }}"
                                                data-stok="{{ $b->stok_barang }}">
                                                {{ $b->nama_barang }} {{ isset($b->nama_satuan) ? '(' . $b->nama_satuan . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control bg-light input-stok" value="-" readonly>
                                </td>
                                <td>
                                    <input type="number" name="items[0][harga_satuan]" class="form-control bg-light input-harga" readonly>
                                </td>
                                <td>
                                    <input type="number" name="items[0][jumlah]" class="form-control input-jumlah" min="1" value="1" oninput="hitungBaris(this)" required>
                                </td>
                                <td>
                                    <input type="number" name="items[0][subtotal]" class="form-control bg-light input-subtotal" readonly>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Ringkasan Perhitungan --}}
                <div class="row justify-content-end mt-4">
                    <div class="col-md-4">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="fw-semibold">Subtotal:</td>
                                <td class="text-end fw-semibold" id="labelSubtotal">Rp 0</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">PPN (11%):</td>
                                <td class="text-end fw-semibold" id="labelPpn">Rp 0</td>
                            </tr>
                            <tr class="border-top">
                                <td class="fs-5 fw-bold">Total:</td>
                                <td class="text-end fs-5 fw-bold text-primary" id="labelTotal">Rp 0</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white text-end py-3">
                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                    Simpan Penjualan
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    let indexBaris = 1;

    function pilihBarang(selectEl) {
        const row = selectEl.closest('tr');
        const option = selectEl.options[selectEl.selectedIndex];
        const harga = parseFloat(option.dataset.harga || 0);   // sudah termasuk margin
        const stok  = parseInt(option.dataset.stok || 0);

        row.querySelector('.input-stok').value = stok;
        row.querySelector('.input-harga').value = harga;

        const inputJumlah = row.querySelector('.input-jumlah');
        if (stok > 0) {
            inputJumlah.max = stok;
        }

        hitungBaris(inputJumlah);
    }

    function hitungBaris(inputEl) {
        const row = inputEl.closest('tr');
        const harga = parseFloat(row.querySelector('.input-harga').value || 0);
        const jumlah = parseInt(row.querySelector('.input-jumlah').value || 0);
        const subtotal = harga * jumlah;

        row.querySelector('.input-subtotal').value = subtotal;
        hitungTotalKeseluruhan();
    }

    function hitungTotalKeseluruhan() {
        let subtotalSemua = 0;
        document.querySelectorAll('.input-subtotal').forEach(function (el) {
            subtotalSemua += parseFloat(el.value || 0);
        });

        const ppn = Math.round(subtotalSemua * 0.11);
        const total = subtotalSemua + ppn;

        document.getElementById('labelSubtotal').innerText = 'Rp ' + subtotalSemua.toLocaleString('id-ID');
        document.getElementById('labelPpn').innerText = 'Rp ' + ppn.toLocaleString('id-ID');
        document.getElementById('labelTotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    function tambahBaris() {
        const tbody = document.getElementById('bodyItem');
        const firstRow = tbody.querySelector('.baris-item');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('select, input').forEach(function (el) {
            if (el.name) {
                el.name = el.name.replace(/\[\d+\]/, '[' + indexBaris + ']');
            }
            if (el.classList.contains('input-jumlah')) {
                el.value = 1;
            } else if (el.classList.contains('input-stok')) {
                el.value = '-';
            } else {
                el.value = '';
            }
        });

        tbody.appendChild(newRow);
        indexBaris++;
    }

    function hapusBaris(btn) {
        const tbody = document.getElementById('bodyItem');
        if (tbody.querySelectorAll('.baris-item').length > 1) {
            btn.closest('tr').remove();
            hitungTotalKeseluruhan();
        } else {
            alert('Minimal harus ada 1 barang.');
        }
    }
</script>
@endsection