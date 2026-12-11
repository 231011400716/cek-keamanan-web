@extends('layouts.pemilik')
@section('title', 'Tagihan & Denda')
@section('page_title', 'Manajemen Tagihan Sewa & Denda Otomatis')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted small mb-0">Denda keterlambatan dihitung otomatis jika melewati masa tenggang (<em>grace period</em>).</p>
    <form action="/pemilik/tagihan/generate" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary rounded-3">
            <i class="bi bi-arrow-repeat me-1"></i> Generate Tagihan Bulan Ini (H-7)
        </button>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Kode / Periode</th>
                    <th>Penghuni & Kamar</th>
                    <th>Jatuh Tempo</th>
                    <th>Sewa + Denda</th>
                    <th>Status</th>
                    <th>Bukti Bayar</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tagihans as $t)
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold">{{ $t->kode_tagihan }}</div>
                        <small class="text-muted">{{ $t->periode_bulan }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $t->penghuni->user->name }}</div>
                        <span class="badge bg-dark">Kamar {{ $t->kamar->nomor_kamar }}</span>
                    </td>
                    <td class="small">
                        {{ \Carbon\Carbon::parse($t->jatuh_tempo)->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="fw-bold">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</div>
                        @if($t->nominal_denda > 0)
                            <small class="text-danger fw-semibold">Sewa Rp {{ number_format($t->nominal_sewa,0,',','.') }} + Denda Rp {{ number_format($t->nominal_denda,0,',','.') }}</small>
                        @else
                            <small class="text-muted">Tanpa denda</small>
                        @endif
                    </td>
                    <td>
                        @if($t->status == 'lunas')
                            <span class="badge bg-success">Lunas</span>
                        @elseif($t->status == 'menunggu_verifikasi')
                            <span class="badge bg-info text-dark">Menunggu Verifikasi</span>
                        @else
                            <span class="badge bg-danger">Belum Bayar</span>
                        @endif
                    </td>
                    <td>
                        @if($t->bukti_bayar)
                            <a href="{{ asset('storage/' . $t->bukti_bayar) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-image"></i> Lihat Bukti
                            </a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        @if($t->status != 'lunas')
                            <form action="/pemilik/tagihan/{{ $t->id }}/wa" method="POST" target="_blank" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Kirim Pengingat WA">
                                    <i class="bi bi-whatsapp"></i>
                                </button>
                            </form>
                            <form action="/pemilik/tagihan/{{ $t->id }}/verifikasi" method="POST" class="d-inline" onsubmit="return confirm('Verifikasi tagihan ini LUNAS dan catat otomatis ke pemasukan kas?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-check2-circle me-1"></i> Verifikasi Lunas
                                </button>
                            </form>
                        @else
                            <span class="text-primary small fw-semibold"><i class="bi bi-check-all"></i> Terverifikasi</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data tagihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection