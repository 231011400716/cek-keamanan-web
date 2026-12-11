<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan {{ $bulan }}/{{ $tahun }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8fafc; }
        .report-box { max-width: 850px; margin: 25px auto; background: #fff; padding: 2.5rem; border-radius: 1rem; border: 1px solid #e2e8f0; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .report-box { border: none; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>
<div class="report-box shadow-sm">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">{{ $pengaturan->nama_kos ?? 'Piko Residence' }}</h4>
            <div class="text-muted small">Laporan Rekapitulasi Buku Kas Bulanan</div>
        </div>
        <div class="text-end">
            <div class="fw-bold">Periode: {{ \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y') }}</div>
            <small class="text-muted">Dicetak: {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-4">
            <div class="border rounded-3 p-3">
                <small class="text-muted d-block">Total Pemasukan</small>
                <strong class="text-success fs-5">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong>
            </div>
        </div>
        <div class="col-4">
            <div class="border rounded-3 p-3">
                <small class="text-muted d-block">Total Pengeluaran</small>
                <strong class="text-danger fs-5">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong>
            </div>
        </div>
        <div class="col-4">
            <div class="border rounded-3 p-3 bg-light">
                <small class="text-muted d-block">Laba / Saldo Bersih</small>
                <strong class="text-primary fs-5">Rp {{ number_format($saldoBersih, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    <table class="table table-bordered table-sm align-middle small mb-4">
        <thead class="table-light">
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th class="text-end">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($keuangans as $kas)
            <tr>
                <td>{{ \Carbon\Carbon::parse($kas->tanggal)->format('d/m/Y') }}</td>
                <td>{{ ucfirst($kas->jenis) }}</td>
                <td>{{ $kas->kategori }}</td>
                <td>{{ $kas->keterangan }}</td>
                <td class="text-end fw-semibold {{ $kas->jenis == 'pemasukan' ? 'text-success' : 'text-danger' }}">
                    {{ $kas->jenis == 'pemasukan' ? '+' : '-' }} Rp {{ number_format($kas->nominal, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="text-end no-print">
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>
</div>
</body>
</html>