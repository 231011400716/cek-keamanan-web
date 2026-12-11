@extends('layouts.pemilik')
@section('title', 'Keluhan Fasilitas')
@section('page_title', 'Manajemen Keluhan & Perawatan Fasilitas')

@section('content')
<p class="text-muted small mb-3">Jika keluhan diselesaikan dengan biaya perbaikan, nominal tersebut otomatis dicatat sebagai pengeluaran di Buku Kas.</p>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Tanggal & Kamar</th>
                    <th>Keluhan</th>
                    <th>Prioritas</th>
                    <th>Foto</th>
                    <th>Status & Biaya</th>
                    <th class="text-end pe-4">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($keluhans as $k)
                <tr>
                    <td class="ps-4">
                        <span class="badge bg-dark">Kamar {{ $k->kamar->nomor_kamar }}</span>
                        <div class="fw-semibold small mt-1">{{ $k->penghuni->user->name }}</div>
                        <small class="text-muted">{{ $k->created_at->format('d/m/Y H:i') }}</small>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $k->judul }}</div>
                        <div class="small text-muted">{{ $k->deskripsi }}</div>
                        @if($k->catatan_pemilik)
                            <div class="small text-primary mt-1">Catatan: {{ $k->catatan_pemilik }}</div>
                        @endif
                    </td>
                    <td>
                        @if($k->prioritas == 'darurat')
                            <span class="badge bg-danger">Darurat</span>
                        @elseif($k->prioritas == 'sedang')
                            <span class="badge bg-warning text-dark">Sedang</span>
                        @else
                            <span class="badge bg-secondary">Rendah</span>
                        @endif
                    </td>
                    <td>
                        @if($k->foto_keluhan)
                            <a href="{{ asset('storage/' . $k->foto_keluhan) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-image"></i> Foto
                            </a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        @if($k->status == 'selesai')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($k->status == 'diproses')
                            <span class="badge bg-info text-dark">Sedang Diperbaiki</span>
                        @else
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @endif
                        @if($k->biaya_perbaikan > 0)
                            <div class="small text-danger fw-semibold mt-1">Biaya: Rp {{ number_format($k->biaya_perbaikan, 0, ',', '.') }}</div>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalKeluhan{{ $k->id }}">
                            Update Status
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada laporan keluhan dari penghuni.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Update Keluhan (Diletakkan di luar tabel agar form berfungsi normal) -->
@foreach($keluhans as $k)
<div class="modal fade" id="modalKeluhan{{ $k->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/pemilik/keluhan/{{ $k->id }}" method="POST" class="modal-content rounded-4">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tindak Lanjut Keluhan Kamar {{ $k->kamar->nomor_kamar }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Penanganan</label>
                    <select name="status" class="form-select">
                        <option value="menunggu" {{ $k->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ $k->status == 'diproses' ? 'selected' : '' }}>Sedang Diperbaiki</option>
                        <option value="selesai" {{ $k->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Biaya Perbaikan / Tukang (Rp)</label>
                    <input type="text" name="biaya_perbaikan" value="{{ $k->biaya_perbaikan }}" class="form-control">
                    <small class="text-muted">Jika status dipilih <strong>Selesai</strong> & biaya > 0, otomatis dicatat ke pengeluaran kas.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Catatan untuk Penghuni</label>
                    <textarea name="catatan_pemilik" class="form-control" rows="2">{{ $k->catatan_pemilik }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection