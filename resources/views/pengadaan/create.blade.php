<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengadaan | Inventori UTS PBD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="mb-0">Pengadaan Barang</h3>
            <small class="text-muted">Form tambah transaksi pengadaan baru</small>
        </div>
        <a href="{{ route('pengadaan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('pengadaan.store') }}" method="POST" class="card shadow-sm p-4">
        @csrf
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Vendor</label>
                <select name="vendor_idvendor" class="form-select" required>
                    <option value="">-- Pilih Vendor --</option>
                    @foreach ($vendor as $v)
                        <option value="{{ $v->idvendor }}" {{ old('vendor_idvendor') == $v->idvendor ? 'selected' : '' }}>
                            {{ $v->nama_vendor }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">User / Pembuat</label>
                <select name="user_iduser" class="form-select" required>
                    <option value="">-- Pilih User --</option>
                    @foreach ($user as $u)
                        <option value="{{ $u->iduser }}" {{ old('user_iduser') == $u->iduser ? 'selected' : '' }}>
                            {{ $u->username }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Detail Barang</h5>
            <button type="button" class="btn btn-sm btn-success" id="addRow">+ Tambah Baris</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45%;">Barang</th>
                        <th style="width: 20%;">Harga Satuan</th>
                        <th style="width: 15%;">Jumlah</th>
                        <th style="width: 15%;">Estimasi Subtotal</th>
                        <th style="width: 5%;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    <tr>
                        <td>
                            <select name="idbarang[]" class="form-select barang-select" required>
                                <option value="" data-harga="0">-- Pilih Barang --</option>
                                @foreach ($barang as $b)
                                    <option value="{{ $b->idbarang }}"
                                            data-harga="{{ $b->harga }}"
                                            data-stok="{{ $b->stok_barang ?? 0 }}">
                                        {{ $b->nama }} @if ($b->nama_satuan) ({{ $b->nama_satuan }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control harga-display bg-light" value="Rp 0" readonly>
                        </td>
                        <td>
                            <input type="number" name="jumlah[]" class="form-control jumlah-input" min="1" value="1" required>
                        </td>
                        <td>
                            <input type="text" class="form-control subtotal-display bg-light" value="Rp 0" readonly>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-danger remove-row">&times;</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end mt-2 mb-3">
            <div class="col-md-4">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th>Estimasi Subtotal:</th>
                        <td class="text-end" id="estSubtotal">Rp 0</td>
                    </tr>
                    <tr>
                        <th>Estimasi PPN (11%):</th>
                        <td class="text-end" id="estPpn">Rp 0</td>
                    </tr>
                    <tr class="border-top">
                        <th>Estimasi Total:</th>
                        <td class="text-end fw-bold text-primary" id="estTotal">Rp 0</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">Simpan Pengadaan</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const tbody = document.getElementById('tbody');
    const formatRp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    function hitungEstimasi() {
        let subtotalSemua = 0;

        Array.from(tbody.rows).forEach(row => {
            const select = row.querySelector('.barang-select');
            const harga  = parseInt(select.selectedOptions[0]?.dataset.harga) || 0;
            const jumlah = parseInt(row.querySelector('.jumlah-input').value) || 0;
            const sub    = harga * jumlah;

            row.querySelector('.harga-display').value = formatRp(harga);
            row.querySelector('.subtotal-display').value = formatRp(sub);
            subtotalSemua += sub;
        });

        const ppn = Math.round(subtotalSemua * 0.11);
        document.getElementById('estSubtotal').textContent = formatRp(subtotalSemua);
        document.getElementById('estPpn').textContent = formatRp(ppn);
        document.getElementById('estTotal').textContent = formatRp(subtotalSemua + ppn);
    }

    document.getElementById('addRow').addEventListener('click', () => {
        const clone = tbody.rows[0].cloneNode(true);
        clone.querySelector('.barang-select').value = '';
        clone.querySelector('.harga-display').value = 'Rp 0';
        clone.querySelector('.jumlah-input').value = 1;
        clone.querySelector('.subtotal-display').value = 'Rp 0';
        tbody.appendChild(clone);
    });

    tbody.addEventListener('change', e => {
        if (e.target.classList.contains('barang-select')) {
            hitungEstimasi();
        }
    });

    tbody.addEventListener('input', e => {
        if (e.target.classList.contains('jumlah-input')) {
            hitungEstimasi();
        }
    });

    tbody.addEventListener('click', e => {
        if (e.target.classList.contains('remove-row') && tbody.rows.length > 1) {
            e.target.closest('tr').remove();
            hitungEstimasi();
        }
    });
</script>
</body>
</html>