<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Penghuni - {{ $pengaturan->nama_kos ?? 'Kosan Piko' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }
        .navbar-piko {
            background: linear-gradient(135deg, #0b1324 0%, #065f46 100%);
        }
        .card {
            border: 1px solid rgba(226, 232, 240, 0.85) !important;
            transition: box-shadow 0.2s ease;
        }
        .card:hover {
            box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.08) !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
        }
        .text-primary { color: #059669 !important; }
        .border-primary { border-color: #10b981 !important; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-piko shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/penghuni/dashboard">
            <span class="bg-success text-white rounded-3 px-2 py-1 shadow-sm"><i class="bi bi-houses-fill"></i></span>
            <span>{{ $pengaturan->nama_kos ?? 'Kosan Piko' }}</span>
        </a>
        <div class="d-flex align-items-center gap-3 text-white">
            <span class="small d-none d-md-inline">Halo, <strong>{{ $user->name }}</strong></span>
            <form action="/logout" method="POST">
                @csrf
                <button class="btn btn-sm btn-light text-success fw-bold rounded-3 px-3">Keluar</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm">
            <ul class="mb-0 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(!$penghuni)
        <div class="alert alert-warning rounded-4">Akun Anda saat ini tidak terhubung dengan kamar aktif. Hubungi Pemilik Kos.</div>
    @else
        <!-- Info Kamar & Rekening -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <span class="text-muted small fw-semibold">Kamar Hunian Anda</span>
                    <h3 class="fw-bold text-primary mt-1 mb-1">Kamar {{ $penghuni->kamar->nomor_kamar }}</h3>
                    <div class="small text-dark fw-semibold">{{ $penghuni->kamar->tipe_kamar }}</div>
                    <div class="small text-muted mt-1">{{ $penghuni->kamar->fasilitas }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <span class="text-muted small fw-semibold">Siklus Jatuh Tempo & Masa Aktif</span>
                    <h4 class="fw-bold mt-1 mb-1">Setiap Tanggal {{ $penghuni->tanggal_jatuh_tempo }}</h4>
                    <div class="small text-muted">Aktif s/d: <strong>{{ \Carbon\Carbon::parse($penghuni->aktif_sampai)->translatedFormat('d F Y') }}</strong></div>
                    <div class="small text-success fw-semibold mt-1">Deposit tersimpan: Rp {{ number_format($penghuni->uang_deposit, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 text-white" style="background: linear-gradient(145deg, #0b1324 0%, #1e293b 100%);">
                    <span class="text-white-50 small fw-semibold">Rekening Pembayaran Resmi</span>
                    <div class="fw-bold mt-2 mb-2">{{ $pengaturan->info_rekening }}</div>
                    <small class="text-warning">
                        <i class="bi bi-info-circle me-1"></i> Masa tenggang {{ $pengaturan->grace_period_hari }} hari. Lewat masa tenggang dikenakan denda Rp {{ number_format($pengaturan->denda_per_hari,0,',','.') }}/hari.
                    </small>
                </div>
            </div>
        </div>

        <!-- Papan Pengumuman -->
        @if($pengumumans->count() > 0)
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 border-start border-primary border-4">
            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-megaphone-fill me-1"></i> Pengumuman Kosan Piko</h6>
            @foreach($pengumumans as $info)
                <div class="mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="fw-bold small">{{ $info->judul }}</div>
                    <div class="small text-muted">{{ $info->isi }}</div>
                </div>
            @endforeach
        </div>
        @endif

        <div class="row g-4">
            <!-- Riwayat & Pembayaran Tagihan -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3">Tagihan Sewa & Bukti Pembayaran</h6>
                    @forelse($penghuni->tagihans as $t)
                        <div class="border rounded-4 p-3 mb-3 {{ $t->nominal_denda > 0 && $t->status != 'lunas' ? 'border-danger bg-danger-subtle bg-opacity-10' : '' }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="fw-bold">{{ $t->kode_tagihan }}</span> — <span class="text-muted small">{{ $t->periode_bulan }}</span>
                                    <div class="small text-muted">Jatuh Tempo: <strong>{{ \Carbon\Carbon::parse($t->jatuh_tempo)->format('d/m/Y') }}</strong></div>
                                </div>
                                @if($t->status == 'lunas')
                                    <span class="badge bg-success">LUNAS</span>
                                @elseif($t->status == 'menunggu_verifikasi')
                                    <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                                @else
                                    <span class="badge bg-danger">Belum Bayar</span>
                                @endif
                            </div>

                            <div class="mt-2 pt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="fw-bold fs-5">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</div>
                                    @if($t->nominal_denda > 0)
                                        <small class="text-danger fw-semibold">Termasuk denda keterlambatan: Rp {{ number_format($t->nominal_denda, 0, ',', '.') }}</small>
                                    @endif
                                </div>

                                @if($t->status == 'lunas')
                                    <a href="/penghuni/tagihan/{{ $t->id }}/kuitansi" target="_blank" class="btn btn-sm btn-outline-success rounded-3">
                                        <i class="bi bi-printer me-1"></i> Cetak Kuitansi
                                    </a>
                                @else
                                    <form action="/penghuni/tagihan/{{ $t->id }}/bayar" method="POST" enctype="multipart/form-data" class="d-flex gap-2 align-items-center">
                                        @csrf
                                        <input type="file" name="bukti_bayar" class="form-control form-control-sm" accept="image/*" required>
                                        <button class="btn btn-sm btn-primary text-nowrap rounded-3">Upload Bukti</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada tagihan.</p>
                    @endforelse
                </div>
            </div>

            <!-- Form & Riwayat Keluhan Kamar -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-tools me-1 text-primary"></i> Laporkan Kerusakan / Keluhan Kamar</h6>
                    <form action="/penghuni/keluhan" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Judul Keluhan</label>
                            <input type="text" name="judul" class="form-control form-control-sm" placeholder="Contoh: AC tidak dingin / Keran air bocor" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Tingkat Prioritas</label>
                            <select name="prioritas" class="form-select form-select-sm">
                                <option value="rendah">Rendah (Bisa menunggu)</option>
                                <option value="sedang" selected>Sedang</option>
                                <option value="darurat">Darurat (Listrik mati / Air bocor parah)</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Deskripsi Detail</label>
                            <textarea name="deskripsi" class="form-control form-control-sm" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Foto Bukti Kerusakan (Opsional)</label>
                            <input type="file" name="foto_keluhan" class="form-control form-control-sm" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-3">Kirim Laporan Keluhan</button>
                    </form>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3">Status Laporan Keluhan Anda</h6>
                    @forelse($penghuni->keluhans as $klh)
                        <div class="border rounded-3 p-3 mb-2">
                            <div class="d-flex justify-content-between">
                                <strong class="small">{{ $klh->judul }}</strong>
                                @if($klh->status == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($klh->status == 'diproses')
                                    <span class="badge bg-info text-dark">Diproses</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @endif
                            </div>
                            <div class="small text-muted mt-1">{{ $klh->deskripsi }}</div>
                            @if($klh->catatan_pemilik)
                                <div class="small text-primary mt-1">Respon Pemilik: {{ $klh->catatan_pemilik }}</div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted small mb-0">Belum ada riwayat keluhan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>