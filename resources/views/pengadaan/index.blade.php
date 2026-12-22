@extends('layouts.app')

@section('title', 'Tambah Pengadaan')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengadaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Data Pengadaan</h3>
        <a href="{{ route('pengadaan.create') }}" class="btn btn-primary">+ Tambah Pengadaan</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Waktu</th>
                        <th>Vendor</th>
                        <th>Dibuat Oleh</th>
                        <th>Subtotal</th>
                        <th>PPN</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->waktu }}</td>
                            <td>{{ $item->vendor }}</td>
                            <td>{{ $item->dibuat_oleh }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->ppn, 0, ',', '.') }}</td>
                            <td class="fw-bold">Rp {{ number_format($item->{'total harga'}, 0, ',', '.') }}</td>
                            <td>
                                @if ($item->status_pengadaan === 'Selesai')
                                    <span class="badge bg-success">{{ $item->status_pengadaan }}</span>
                                @elseif ($item->status_pengadaan === 'Proses')
                                    <span class="badge bg-warning text-dark">{{ $item->status_pengadaan }}</span>
                                @elseif ($item->status_pengadaan === 'Batal')
                                    <span class="badge bg-danger"> {{ $item->status_pengadaan }} </span>
                                @elseif ($item->status_pengadaan === 'Diterima')
                                    <span class="badge bg-info text-dark"> Diterima Sebagian </span>
                                @elseif ($item->status_pengadaan === 'Ditutup')
                                    <span class="badge bg-secondary"> {{ $item->status_pengadaan }} </span>
                                @else
                                    <span class="badge bg-secondary">{{ $item->status_pengadaan }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pengadaan.show', $item->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center">Data pengadaan belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>

@endsection

@push('scripts')
<script>
    // script halaman, misalnya hitungEstimasi()
</script>
@endpush