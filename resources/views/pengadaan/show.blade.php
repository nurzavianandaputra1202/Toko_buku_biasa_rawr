<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengadaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Detail Pengadaan #{{ $header->id }}</h3>
        <a href="{{ route('pengadaan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body row">
            <div class="col-md-3"><strong>Vendor:</strong> {{ $header->vendor }}</div>
            <div class="col-md-3"><strong>Dibuat Oleh:</strong> {{ $header->dibuat_oleh }}</div>
            <div class="col-md-3"><strong>Waktu:</strong> {{ $header->waktu }}</div>
            <div class="col-md-3"><strong>Status:</strong> {{ $header->status_pengadaan }}</div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th>Jumlah Barang</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($detail as $i => $d)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $d->nama_barang ?? '-' }}</td>
                            <td>{{ $d->satuan ?? '-' }}</td>
                            <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                            <td>{{ $d->jumlah_barang }}</td>
                            <td>Rp {{ number_format($d->sub_total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada detail barang.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end">Subtotal</th>
                        <th>Rp {{ number_format($header->subtotal, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                        <th colspan="5" class="text-end">PPN</th>
                        <th>Rp {{ number_format($header->ppn, 0, ',', '.') }}</th>
                    </tr>
                    <tr class="table-primary">
                        <th colspan="5" class="text-end">Total Harga</th>
                        <th>Rp {{ number_format($header->{'total harga'}, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @if ($header->status_pengadaan === 'Proses')
        <div class="mt-3 text-start">
            <form action="{{ route('pengadaan.batal', $header->id) }}" method="POST"
                class="d-inline" onsubmit="return confirm('Apakah anda yakin ingin membatalkan pengadaan ini?')">
                @csrf
                <button type="submit" class="btn btn-danger">Batalkan Pengadaan</button>
            </form>
        </div>
    @endif
</div>
</body>
</html>