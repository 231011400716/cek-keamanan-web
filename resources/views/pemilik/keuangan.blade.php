@extends('layouts.pemilik')
@section('title', 'Buku Kas Keuangan')
@section('page_title', 'Buku Kas & Laporan Keuangan Kosan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <span class="text-muted small fw-semibold">Total Pemasukan</span>
            <h4 class="fw-bold text-success mb-0 mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <span class="text-muted small fw-semibold">Total Pengeluaran</span>
            <h4 class="fw-bold text-danger mb-0 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <span class="text-muted small fw-semibold">Laba / Saldo Bersih Periode Ini</span>
            <h4 class="fw-bold text-primary mb-0 mt-1">Rp {{ number_format($saldoBersih, 0, ',', '.') }}</h4>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <form method="GET" class="d-flex gap-2">
        <select name="bulan" class="form-select form-select-sm">
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == sprintf('%02d', $m) ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                </option>
            @endfor
        </select>
        <input type="number" name="tahun" value="{{ $tahun }}" class="form-control form-control-sm" style="width: 95px;">
        <button class="btn btn-sm btn-outline-primary">Filter</button>
    </form>

   <div class="d-flex flex-wrap gap-2">
        <a href="/pemilik/keuangan/export?bulan={{ $bulan }}&tahun={{ $tahun }}" class="btn btn-outline-success rounded-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (CSV)
        </a>
        <a href="/pemilik/keuangan/cetak?bulan={{ $bulan }}&tahun={{ $tahun }}" target="_blank" class="btn btn-outline-secondary rounded-3">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </a>
        <button class="btn btn-primary rounded-3" data-bs-toggle="modal" data-bs-target="#modalKas">
            <i class="bi bi-plus-lg me-1"></i> Catat Transaksi Manual
        </button>
    </div>
        <i class="bi bi-plus-lg me-1"></i> Catat Transaksi Manual
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Tanggal</th>
                    <th>Jenis</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th class="text-end">Nominal</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($keuangans as $kas)
                <tr>
                    <td class="ps-4 small">{{ \Carbon\Carbon::parse($kas->tanggal)->format('d/m/Y') }}</td>
                    <td>
                        @if($kas->jenis == 'pemasukan')
                            <span class="badge bg-success-subtle text-success">Pemasukan</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger">Pengeluaran</span>
                        @endif
                    </td>
                    <td class="fw-semibold small">{{ $kas->kategori }}</td>
                    <td class="small">{{ $kas->keterangan }}</td>
                    <td class="text-end fw-bold {{ $kas->jenis == 'pemasukan' ? 'text-success' : 'text-danger' }}">
                        {{ $kas->jenis == 'pemasukan' ? '+' : '-' }} Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                    </td>
                    <td class="text-end pe-4">
                        <form action="/pemilik/keuangan/{{ $kas->id }}" method="POST" onsubmit="return confirm('Hapus catatan transaksi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada catatan transaksi pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Catat Transaksi Manual -->
<div class="modal fade" id="modalKas" tabindex="-1">
    <div class="modal-dialog">
        <form action="/pemilik/keuangan" method="POST" class="modal-content rounded-4">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Catat Transaksi Keuangan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Jenis Transaksi</label>
                    <select name="jenis" class="form-select" required>
                        <option value="pengeluaran">Pengeluaran </option>
                        <option value="pemasukan">Pemasukan </option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <input type="text" name="kategori" class="form-control" placeholder="Contoh: Listrik & WiFi, Sampah, Perawatan" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nominal (Rp)</label>
                    <input type="number" name="nominal" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Rincian transaksi..." required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>
@endsection