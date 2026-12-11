@extends('layouts.pemilik')
@section('title', 'Manajemen Kamar')
@section('page_title', 'Manajemen Data Kamar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">Kelola daftar kamar kos, tarif bulanan, fasilitas, dan status ketersediaan.</p>
    <button class="btn btn-primary rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambahKamar">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kamar
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">No. Kamar</th>
                    <th>Tipe Kamar</th>
                    <th>Harga / Bulan</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th>Penghuni Aktif</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kamars as $k)
                <tr>
                    <td class="ps-4 fw-bold">{{ $k->nomor_kamar }}</td>
                    <td>{{ $k->tipe_kamar }}</td>
                    <td>Rp {{ number_format($k->harga_bulanan, 0, ',', '.') }}</td>
                    <td class="small text-muted">{{ $k->fasilitas ?? '-' }}</td>
                    <td>
                        @if($k->status == 'tersedia')
                            <span class="badge bg-success-subtle text-success">Tersedia</span>
                        @elseif($k->status == 'terisi')
                            <span class="badge bg-primary-subtle text-primary">Terisi</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning">Perbaikan</span>
                        @endif
                    </td>
                    <td class="small">{{ $k->penghuniAktif?->user?->name ?? '-' }}</td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $k->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="/pemilik/kamar/{{ $k->id }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kamar ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit Kamar -->
                <div class="modal fade" id="modalEdit{{ $k->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="/pemilik/kamar/{{ $k->id }}" method="POST" class="modal-content rounded-4">
                            @csrf @method('PUT')
                            <div class="modal-header">
                                <h6 class="modal-title fw-bold">Edit Kamar {{ $k->nomor_kamar }}</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Nomor Kamar</label>
                                    <input type="text" name="nomor_kamar" value="{{ $k->nomor_kamar }}" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Tipe Kamar</label>
                                    <input type="text" name="tipe_kamar" value="{{ $k->tipe_kamar }}" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Harga Bulanan (Rp)</label>
                                    <input type="number" name="harga_bulanan" value="{{ $k->harga_bulanan }}" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Status Kamar</label>
                                    <select name="status" class="form-select">
                                        <option value="tersedia" {{ $k->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="terisi" {{ $k->status == 'terisi' ? 'selected' : '' }}>Terisi</option>
                                        <option value="perbaikan" {{ $k->status == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Fasilitas</label>
                                    <textarea name="fasilitas" class="form-control" rows="2">{{ $k->fasilitas }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Kamar -->
<div class="modal fade" id="modalTambahKamar" tabindex="-1">
    <div class="modal-dialog">
        <form action="/pemilik/kamar" method="POST" class="modal-content rounded-4">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Kamar Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" class="form-control" placeholder="Contoh: C-01" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tipe Kamar</label>
                    <input type="text" name="tipe_kamar" class="form-control" placeholder="Contoh: AC + KM Dalam" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Harga Bulanan (Rp)</label>
                    <input type="number" name="harga_bulanan" class="form-control" placeholder="1200000" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Fasilitas</label>
                    <textarea name="fasilitas" class="form-control" rows="2" placeholder="Kasur, Lemari, AC, WiFi..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Kamar</button>
            </div>
        </form>
    </div>
</div>
@endsection