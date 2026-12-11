@extends('layouts.pemilik')
@section('title', 'Dashboard Pemilik')
@section('page_title', 'Dashboard & Kalender Visual Jatuh Tempo')

@section('content')
<!-- Pengingat Otomatis Jatuh Tempo Hari Ini (Tombol WA Gratis Tanpa API) -->
@if(isset($jatuhTempoHariIni) && count($jatuhTempoHariIni) > 0)
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden border-start border-primary border-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3 px-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-whatsapp fs-5"></i>
            <span class="fw-bold">Pengingat Tagihan Jatuh Tempo Hari Ini ({{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }})</span>
        </div>
        <span class="badge bg-white text-primary rounded-pill px-3">{{ count($jatuhTempoHariIni) }} Penghuni</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>No. WhatsApp</th>
                        <th>Total Tagihan</th>
                        <th class="text-end pe-4">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jatuhTempoHariIni as $item)
                    <tr>
                        <td class="ps-4 fw-bold text-dark">{{ $item['nama'] }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">Kamar {{ $item['kamar'] }}</span></td>
                        <td>{{ $item['no_wa'] }}</td>
                        <td class="fw-bold text-primary">Rp {{ number_format($item['nominal'], 0, ',', '.') }}</td>
                        <td class="text-end pe-4">
                            <a href="{{ $item['link_wa'] }}" target="_blank" class="btn btn-primary btn-sm rounded-3 px-3">
                                <i class="bi bi-whatsapp me-1"></i> Kirim Pengingat WA
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Kartu Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Okupansi Kamar</span>
                <span class="badge bg-primary-subtle text-primary rounded-3 p-2"><i class="bi bi-door-open-fill"></i></span>
            </div>
            <h4 class="fw-bold mb-0">{{ $kamarTerisi }} / {{ $totalKamar }} Terisi</h4>
            <small class="text-primary fw-medium">{{ $kamarTersedia }} kamar tersedia</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Pemasukan Bulan Ini</span>
                <span class="badge bg-primary-subtle text-primary rounded-3 p-2"><i class="bi bi-arrow-down-left-circle-fill"></i></span>
            </div>
            <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</h4>
            <small class="text-muted">Sewa & denda terverifikasi</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Laba Bersih Bulan Ini</span>
                <span class="badge bg-info-subtle text-info rounded-3 p-2"><i class="bi bi-graph-up-arrow"></i></span>
            </div>
            <h4 class="fw-bold mb-0">Rp {{ number_format($labaBersih, 0, ',', '.') }}</h4>
            <small class="text-danger">Pengeluaran: Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</small>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small fw-semibold">Perlu Tindakan</span>
                <span class="badge bg-warning-subtle text-warning rounded-3 p-2"><i class="bi bi-bell-fill"></i></span>
            </div>
            <h4 class="fw-bold mb-0">{{ $tagihanMenungguVerifikasi + $keluhanAktif }} Item</h4>
            <small class="text-muted">{{ $tagihanMenungguVerifikasi }} verifikasi bayar, {{ $keluhanAktif }} keluhan</small>
        </div>
    </div>
</div>

<!-- Grafik Analitik Keuangan & Okupansi (Chart.js) -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0">Analitik Arus Kas (6 Bulan Terakhir)</h6>
                    <small class="text-muted">Perbandingan pemasukan sewa vs pengeluaran operasional Kosan Piko</small>
                </div>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Real-time</span>
            </div>
            <div style="height: 250px;">
                <canvas id="chartKeuangan"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h6 class="fw-bold mb-0">Persentase Okupansi Kamar</h6>
                <small class="text-muted">Distribusi status seluruh unit kamar</small>
            </div>
            <div class="my-2 d-flex justify-content-center" style="height: 190px;">
                <canvas id="chartOkupansi"></canvas>
            </div>
            <div class="d-flex justify-content-around text-center pt-2 border-top small">
                <div>
                    <span class="fw-bold text-primary d-block">{{ $kamarTerisi }}</span>
                    <span class="text-muted">Terisi</span>
                </div>
                <div>
                    <span class="fw-bold text-secondary d-block">{{ $kamarTersedia }}</span>
                    <span class="text-muted">Tersedia</span>
                </div>
                <div>
                    <span class="fw-bold text-warning d-block">{{ $kamarPerbaikan }}</span>
                    <span class="text-muted">Perbaikan</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Kalender Visual Jatuh Tempo -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-0">Kalender Visual Jatuh Tempo Penghuni</h6>
                    <small class="text-muted">Periode: <strong>{{ $tanggalAwal->translatedFormat('F Y') }}</strong></small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @php
                        $prev = $tanggalAwal->copy()->subMonth();
                        $next = $tanggalAwal->copy()->addMonth();
                    @endphp
                    <a href="?bulan={{ $prev->month }}&tahun={{ $prev->year }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-left"></i></a>
                    <a href="/pemilik/dashboard" class="btn btn-sm btn-outline-primary">Bulan Ini</a>
                    <a href="?bulan={{ $next->month }}&tahun={{ $next->year }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-right"></i></a>
                </div>
            </div>

            <!-- Legenda -->
            <div class="d-flex flex-wrap gap-3 small mb-3">
                <span><span class="badge bg-success">&nbsp;</span> Lunas</span>
                <span><span class="badge bg-warning text-dark">&nbsp;</span> Mendekati Jatuh Tempo (H-3)</span>
                <span><span class="badge bg-danger">&nbsp;</span> Menunggak</span>
                <span><span class="badge bg-primary">&nbsp;</span> Terjadwal</span>
            </div>

            <div class="calendar-grid text-center fw-bold small text-secondary mb-2">
                <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
            </div>

            <div class="calendar-grid">
                @for($i = 0; $i < $hariPertama; $i++)
                    <div class="calendar-cell bg-light border-0"></div>
                @endfor

                @for($tgl = 1; $tgl <= $jumlahHari; $tgl++)
                    @php
                        $isToday = $tanggalAwal->copy()->day($tgl)->isToday();
                    @endphp
                    <div class="calendar-cell {{ $isToday ? 'border-primary border-2 bg-primary-subtle bg-opacity-10' : '' }}">
                        <div class="fw-bold {{ $isToday ? 'text-primary' : 'text-dark' }} mb-1">{{ $tgl }}</div>
                        @if(isset($eventsKalender[$tgl]))
                            @foreach($eventsKalender[$tgl] as $ev)
                                <div class="badge bg-{{ $ev['warna'] }} {{ $ev['warna'] == 'warning' ? 'text-dark' : '' }} d-block text-start text-truncate mb-1" title="{{ $ev['nama'] }} ({{ $ev['status'] }})">
                                    {{ $ev['kamar'] }} - {{ explode(' ', $ev['nama'])[0] }}
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Daftar Tagihan Belum Lunas & Denda Real-Time -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Tagihan Aktif & Denda</h6>
                <a href="/pemilik/tagihan" class="small text-decoration-none">Lihat Semua</a>
            </div>

            @forelse($tagihanTerbaru as $t)
                <div class="border rounded-3 p-3 mb-2 {{ $t->nominal_denda > 0 ? 'border-danger bg-danger-subtle bg-opacity-10' : '' }}">
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold text-dark">{{ $t->penghuni->user->name }} ({{ $t->kamar->nomor_kamar }})</span>
                        <span class="badge {{ $t->status == 'menunggu_verifikasi' ? 'bg-info' : 'bg-danger' }}">
                            {{ $t->status == 'menunggu_verifikasi' ? 'Cek Bukti' : 'Belum Bayar' }}
                        </span>
                    </div>
                    <div class="small text-muted mt-1">
                        Jatuh Tempo: <strong>{{ \Carbon\Carbon::parse($t->jatuh_tempo)->format('d/m/Y') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top small">
                        <span>Total: <strong>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</strong></span>
                        @if($t->nominal_denda > 0)
                            <span class="text-danger fw-semibold">+Denda Rp {{ number_format($t->nominal_denda, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-4 small">
                    Semua tagihan penghuni sudah lunas!
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Script Chart.js (Tema Royal Blue) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const formatRupiah = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val);

    // 1. Grafik Batang Pemasukan vs Pengeluaran
    new Chart(document.getElementById('chartKeuangan'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: @json($chartPemasukan),
                    backgroundColor: '#2563eb',
                    borderRadius: 6,
                    barPercentage: 0.65
                },
                {
                    label: 'Pengeluaran',
                    data: @json($chartPengeluaran),
                    backgroundColor: '#f43f5e',
                    borderRadius: 6,
                    barPercentage: 0.65
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ctx.dataset.label + ': ' + formatRupiah(ctx.parsed.y)
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        callback: (val) => val >= 1000000 ? 'Rp ' + (val / 1000000) + ' jt' : 'Rp ' + (val / 1000) + ' rb'
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Grafik Donat Okupansi Kamar
    new Chart(document.getElementById('chartOkupansi'), {
        type: 'doughnut',
        data: {
            labels: ['Terisi', 'Tersedia', 'Perbaikan'],
            datasets: [{
                data: [{{ $kamarTerisi }}, {{ $kamarTersedia }}, {{ $kamarPerbaikan }}],
                backgroundColor: ['#2563eb', '#cbd5e1', '#f59e0b'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endsection