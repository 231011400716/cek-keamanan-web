@extends('layouts.pemilik')
@section('title', 'Pengaturan & Pengumuman')
@section('page_title', 'Pengaturan Akun, Denda & Papan Pengumuman')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Pengaturan Sistem & Akun Pemilik -->
    <div class="col-lg-6">
        <!-- Kartu 1: Konfigurasi Kos & Denda -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h6 class="fw-bold mb-3">Konfigurasi Kos & Aturan Denda Keterlambatan</h6>
            <form action="/pemilik/pengaturan" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kosan</label>
                    <input type="text" name="nama_kos" value="{{ $pengaturan->nama_kos }}" class="form-control" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Masa Tenggang (<em>Grace Period</em> - Hari)</label>
                        <input type="number" name="grace_period_hari" value="{{ $pengaturan->grace_period_hari }}" class="form-control" required>
                        <small class="text-muted">Bebas denda sekian hari setelah jatuh tempo.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nominal Denda per Hari (Rp)</label>
                        <input type="text" name="denda_per_hari" value="{{ $pengaturan->denda_per_hari }}" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Info Rekening Transfer Sewa</label>
                    <input type="text" name="info_rekening" value="{{ $pengaturan->info_rekening }}" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary rounded-3">Simpan Pengaturan</button>
            </form>
        </div>

        <!-- Kartu 2: Manajemen Akun & Ganti Password Pemilik -->
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-1">Manajemen Akun & Ganti Password Pemilik</h6>
            <p class="text-muted small mb-3">Perbarui data login pemilik kos. Kosongkan kolom password jika tidak ingin menggantinya.</p>
            <form action="/pemilik/akun" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Pemilik</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" class="form-control" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email Login</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. WhatsApp Pemilik</label>
                        <input type="text" name="no_wa" value="{{ Auth::user()->no_wa }}" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary rounded-3">
                    <i class="bi bi-shield-lock me-1"></i> Simpan Perubahan Akun
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Papan Pengumuman Penghuni -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3">Papan Pengumuman Dashboard Penghuni</h6>
            <form action="/pemilik/pengumuman" method="POST" class="mb-4">
                @csrf
                <div class="mb-2">
                    <input type="text" name="judul" class="form-control" placeholder="Judul pengumuman..." required>
                </div>
                <div class="mb-2">
                    <textarea name="isi" class="form-control" rows="2" placeholder="Isi pengumuman untuk seluruh penghuni..." required></textarea>
                </div>
                <button type="submit" class="btn btn-sm btn-primary">Publikasikan Pengumuman</button>
            </form>

            <h6 class="small fw-bold text-muted mb-2">Daftar Pengumuman Aktif:</h6>
            @foreach($pengumumans as $info)
                <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="fw-bold small">{{ $info->judul }}</div>
                        <div class="small text-muted">{{ $info->isi }}</div>
                    </div>
                    <form action="/pemilik/pengumuman/{{ $info->id }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection