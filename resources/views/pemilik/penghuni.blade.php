@extends('layouts.pemilik')
@section('title', 'Data Penghuni')
@section('page_title', 'Manajemen Penghuni (Check-in & Check-out)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">Tanggal jatuh tempo bayar otomatis dikunci berdasarkan tanggal masuk masing-masing penghuni.</p>
    <button class="btn btn-primary rounded-3" data-bs-toggle="modal" data-bs-target="#modalCheckin">
        <i class="bi bi-person-plus-fill me-1"></i> Check-in Penghuni Baru
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Nama Penghuni</th>
                    <th>Kamar</th>
                    <th>Tgl Masuk</th>
                    <th>Siklus Jatuh Tempo</th>
                    <th>Deposit</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penghunis as $p)
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold">{{ $p->user->name }}</div>
                        <small class="text-muted">{{ $p->user->email }} | WA: {{ $p->user->no_wa }}</small>
                    </td>
                    <td><span class="badge bg-dark">{{ $p->kamar->nomor_kamar }}</span></td>
                    <td class="small">{{ \Carbon\Carbon::parse($p->tanggal_masuk)->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary">Setiap Tanggal {{ $p->tanggal_jatuh_tempo }}</span>
                    </td>
                    <td class="small">Rp {{ number_format($p->uang_deposit, 0, ',', '.') }}</td>
                    <td>
                        @if($p->status_huni == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Check-out ({{ $p->tanggal_checkout }})</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        @if($p->status_huni == 'aktif')
                            <form action="/pemilik/penghuni/{{ $p->id }}/checkout" method="POST" onsubmit="return confirm('Proses check-out penghuni ini? Kamar akan kembali tersedia.')">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger">Check-out</button>
                            </form>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Check-in Penghuni Baru -->
<div class="modal fade" id="modalCheckin" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="/pemilik/penghuni" method="POST" class="modal-content rounded-4">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Form Check-in Penghuni Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. WhatsApp Aktif</label>
                        <input type="text" name="no_wa" class="form-control" placeholder="0812..." required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email Login Penghuni</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password Awal</label>
                        <input type="text" name="password" value="password123" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Pilih Kamar Tersedia</label>
                        <select name="kamar_id" class="form-select" required>
                            <option value="">-- Pilih Kamar --</option>
                            @foreach($kamarTersedia as $kt)
                                <option value="{{ $kt->id }}">{{ $kt->nomor_kamar }} - {{ $kt->tipe_kamar }} (Rp {{ number_format($kt->harga_bulanan,0,',','.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal Masuk (Menentukan Tgl Jatuh Tempo)</label>
                        <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">NIK (Opsional)</label>
                        <input type="text" name="nik" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Kontak Darurat</label>
                        <input type="text" name="kontak_darurat" class="form-control" placeholder="0813... (Orang Tua)">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Uang Deposit (Rp)</label>
                        <input type="number" name="uang_deposit" value="500000" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Status Pembayaran Sewa Bulan Pertama</label>
                        <select name="status_bayar_awal" class="form-select">
                            <option value="lunas">Sudah Bayar Lunas (Langsung masuk buku kas pemasukan)</option>
                            <option value="belum_bayar">Belum Bayar (Masuk sebagai tagihan aktif)</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Proses Check-in</button>
            </div>
        </form>
    </div>
</div>
@endsection