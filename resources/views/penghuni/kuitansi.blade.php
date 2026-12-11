<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi {{ $tagihan->kode_tagihan }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: system-ui, -apple-system, sans-serif; }
        .receipt-box {
            max-width: 680px;
            margin: 30px auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            padding: 2.5rem;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .receipt-box { border: none; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>
<div class="receipt-box shadow-sm">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">{{ $pengaturan->nama_kos ?? 'Kosan Piko Residence' }}</h4>
            <div class="small text-muted">Bukti Pembayaran Sewa Kos Resmi</div>
        </div>
        <div class="text-end">
            <span class="badge bg-success fs-6 px-3 py-2">LUNAS</span>
            <div class="small text-muted mt-1">{{ $tagihan->kode_tagihan }}</div>
        </div>
    </div>

    <div class="row mb-4 small">
        <div class="col-6">
            <div class="text-muted">Diterima Dari:</div>
            <div class="fw-bold fs-6">{{ $tagihan->penghuni->user->name }}</div>
            <div>Kamar {{ $tagihan->kamar->nomor_kamar }} ({{ $tagihan->kamar->tipe_kamar }})</div>
        </div>
        <div class="col-6 text-end">
            <div class="text-muted">Tanggal Pembayaran:</div>
            <div class="fw-bold">{{ \Carbon\Carbon::parse($tagihan->tanggal_bayar)->translatedFormat('d F Y, H:i') }} WIB</div>
            <div>Periode Sewa: <strong>{{ $tagihan->periode_bulan }}</strong></div>
        </div>
    </div>

    <table class="table table-bordered mb-4">
        <thead class="table-light">
            <tr>
                <th>Rincian Pembayaran</th>
                <th class="text-end">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Biaya Sewa Kamar {{ $tagihan->kamar->nomor_kamar }} ({{ $tagihan->periode_bulan }})</td>
                <td class="text-end">Rp {{ number_format($tagihan->nominal_sewa, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Denda Keterlambatan</td>
                <td class="text-end">Rp {{ number_format($tagihan->nominal_denda, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light fw-bold">
                <td>TOTAL DIBAYAR</td>
                <td class="text-end text-success">Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
        <small class="text-muted">Kuitansi ini diterbitkan secara elektronik oleh sistem dan sah tanpa tanda tangan basah.</small>
        <button onclick="window.print()" class="btn btn-primary no-print">Cetak / Simpan PDF</button>
    </div>
</div>
</body>
</html>