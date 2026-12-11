<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pemilik') - Kosan Piko</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        html, body {
            max-width: 100%;
            overflow-x: hidden;
            background-color: #f4f7f6;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0b1324 0%, #111c33 100%);
            color: #cbd5e1;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.08);
            flex-shrink: 0;
        }
        .offcanvas-sidebar {
            background: linear-gradient(180deg, #0b1324 0%, #111c33 100%);
            color: #cbd5e1;
            width: 275px !important;
        }
        .brand-icon {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
        }
        .sidebar .nav-link, .offcanvas-sidebar .nav-link {
            color: #94a3b8;
            border-radius: 0.7rem;
            padding: 0.68rem 1rem;
            margin-bottom: 0.28rem;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .sidebar .nav-link:hover, .offcanvas-sidebar .nav-link:hover {
            background-color: rgba(16, 185, 129, 0.14);
            color: #34d399;
            transform: translateX(3px);
        }
        .sidebar .nav-link.active, .offcanvas-sidebar .nav-link.active {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        }
        .main-content {
            flex: 1;
            min-width: 0;
            width: 100%;
        }
        .topbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
        }
        /* Penanda biru pada judul halaman aktif di samping tombol Menu */
        .page-heading {
            font-size: clamp(0.88rem, 2.4vw, 1.15rem);
            line-height: 1.3;
            word-break: break-word;
            color: #1d4ed8 !important;
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 0.32rem 0.75rem;
            border-radius: 0.6rem;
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
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
        }
        .text-primary { color: #059669 !important; }
        .bg-primary { background-color: #059669 !important; }
        .bg-primary-subtle { background-color: #d1fae5 !important; }
        .border-primary { border-color: #10b981 !important; }
        .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 700;
            padding-top: 0.85rem;
            padding-bottom: 0.85rem;
        }
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(75px, 1fr));
            gap: 8px;
        }
        .calendar-cell {
            min-height: 84px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 0.7rem;
            padding: 8px;
            font-size: 0.78rem;
            transition: all 0.18s ease;
        }
        .calendar-cell:hover {
            border-color: #10b981;
            background-color: #f0fdf4;
        }

        /* ===============================================================
           OPTIMASI RESPONSIF HP (< 768px) AGAR RAPI & PUNYA RUANG TEPI
           =============================================================== */
        @media (max-width: 767.98px) {
            .card.p-4 { padding: 1rem !important; }
            .card.p-3 { padding: 0.85rem 1rem !important; }
            .card h4 { font-size: 1.2rem !important; }

            /* Susun tombol & filter di atas tabel agar tidak bertumpuk */
            main .d-flex.flex-wrap.justify-content-between {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 0.6rem !important;
            }
            main .d-flex.flex-wrap.justify-content-between > form,
            main .d-flex.flex-wrap.justify-content-between > div,
            main .d-flex.flex-wrap.justify-content-between > a,
            main .d-flex.flex-wrap.justify-content-between > button {
                width: 100% !important;
            }
            main .d-flex.flex-wrap.gap-2 {
                display: grid !important;
                grid-template-columns: 1fr 1fr;
                gap: 0.5rem !important;
            }
            main .d-flex.flex-wrap.gap-2 > :last-child:nth-child(odd) {
                grid-column: span 2;
            }
            main .d-flex.flex-wrap.gap-2 .btn {
                width: 100%;
                font-size: 0.8rem;
                white-space: normal;
            }

            /* Ubah Tabel menjadi Kartu Vertikal Rapi Tanpa Geser Kiri-Kanan */
            .table-responsive {
                overflow-x: visible !important;
                background: transparent !important;
            }
            .card:has(.table-responsive) {
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
            }
            table.mobile-cards,
            table.mobile-cards thead,
            table.mobile-cards tbody,
            table.mobile-cards th,
            table.mobile-cards td,
            table.mobile-cards tr {
                display: block;
                width: 100%;
            }
            table.mobile-cards thead {
                display: none;
            }
            table.mobile-cards tbody tr {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 1rem;
                padding: 0.9rem 1.15rem;
                margin-bottom: 0.85rem;
                box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
            }
            table.mobile-cards tbody td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 0.85rem;
                padding: 0.55rem 0.25rem !important;
                border-bottom: 1px dashed #e2e8f0;
                font-size: 0.84rem;
            }
            table.mobile-cards tbody td .mobile-cell-val {
                text-align: right;
                word-break: break-word;
                max-width: 63%;
                padding-right: 0.35rem;
            }
            table.mobile-cards tbody td:last-child {
                border-bottom: none;
                padding-top: 0.75rem !important;
                padding-bottom: 0.1rem !important;
                justify-content: flex-end;
            }
            table.mobile-cards tbody td:last-child .mobile-cell-val {
                max-width: 100%;
                display: flex;
                flex-wrap: wrap;
                justify-content: flex-end;
                gap: 0.4rem;
                padding-right: 0.2rem;
            }
            table.mobile-cards tbody td::before {
                content: attr(data-label);
                font-size: 0.72rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.03em;
                color: #64748b;
                text-align: left;
                flex-shrink: 0;
                padding-top: 2px;
                padding-left: 0.15rem;
            }
            table.mobile-cards tbody td[colspan] {
                display: block;
                text-align: center !important;
                padding: 1.5rem 0 !important;
            }
            table.mobile-cards tbody td[colspan]::before {
                display: none;
            }

            /* Kalender geser sinkron antara nama hari & tanggal */
            .calendar-scroll-box {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 6px;
            }
            .calendar-scroll-box .calendar-grid {
                min-width: 540px;
            }
        }
    </style>
</head>
<body>
<div class="d-flex w-100">
    <!-- Sidebar Desktop (Tampil di Laptop & Tablet Besar) -->
    <aside class="sidebar p-3 d-none d-lg-flex flex-column justify-content-between">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom border-secondary border-opacity-25">
                <div class="brand-icon text-white rounded-3 p-2">
                    <i class="bi bi-houses-fill fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold text-white lh-1">Kosan Piko</div>
                    <small style="font-size: 0.72rem; color: #34d399;">Panel Pemilik Kos</small>
                </div>
            </div>

            <nav class="nav flex-column">
                <a href="/pemilik/dashboard" class="nav-link {{ request()->is('pemilik/dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard & Kalender
                </a>
                <a href="/pemilik/kamar" class="nav-link {{ request()->is('pemilik/kamar*') ? 'active' : '' }}">
                    <i class="bi bi-door-closed-fill me-2"></i> Data Kamar
                </a>
                <a href="/pemilik/penghuni" class="nav-link {{ request()->is('pemilik/penghuni*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-2"></i> Data Penghuni
                </a>
                <a href="/pemilik/tagihan" class="nav-link {{ request()->is('pemilik/tagihan*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff me-2"></i> Tagihan & Denda
                </a>
                <a href="/pemilik/keluhan" class="nav-link {{ request()->is('pemilik/keluhan*') ? 'active' : '' }}">
                    <i class="bi bi-tools me-2"></i> Keluhan Fasilitas
                </a>
                <a href="/pemilik/keuangan" class="nav-link {{ request()->is('pemilik/keuangan*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2 me-2"></i> Buku Kas Keuangan
                </a>
                <a href="/pemilik/pengaturan" class="nav-link {{ request()->is('pemilik/pengaturan*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill me-2"></i> Pengaturan & Info
                </a>
            </nav>
        </div>

        <div class="pt-3 border-top border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2 px-2 mb-3">
                <div class="rounded-circle bg-success text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.85rem;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <div class="small text-white fw-semibold text-truncate">{{ Auth::user()->name }}</div>
                    <div class="small text-secondary text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3 fw-semibold">
                    <i class="bi bi-box-arrow-left me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Menu Drawer untuk HP & Tablet -->
    <div class="offcanvas offcanvas-start offcanvas-sidebar p-3 d-lg-none" tabindex="-1" id="mobileSidebar">
        <div class="d-flex align-items-center justify-content-between px-2 py-2 mb-3 border-bottom border-secondary border-opacity-25 flex-shrink-0">
            <div class="d-flex align-items-center gap-2">
                <div class="brand-icon text-white rounded-3 p-2">
                    <i class="bi bi-houses-fill fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold text-white lh-1">Kosan Piko</div>
                    <small style="font-size: 0.72rem; color: #34d399;">Panel Pemilik Kos</small>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body p-0 d-flex flex-column justify-content-between overflow-y-auto">
            <nav class="nav flex-column mb-3">
                <a href="/pemilik/dashboard" class="nav-link {{ request()->is('pemilik/dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard & Kalender
                </a>
                <a href="/pemilik/kamar" class="nav-link {{ request()->is('pemilik/kamar*') ? 'active' : '' }}">
                    <i class="bi bi-door-closed-fill me-2"></i> Data Kamar
                </a>
                <a href="/pemilik/penghuni" class="nav-link {{ request()->is('pemilik/penghuni*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-2"></i> Data Penghuni
                </a>
                <a href="/pemilik/tagihan" class="nav-link {{ request()->is('pemilik/tagihan*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff me-2"></i> Tagihan & Denda
                </a>
                <a href="/pemilik/keluhan" class="nav-link {{ request()->is('pemilik/keluhan*') ? 'active' : '' }}">
                    <i class="bi bi-tools me-2"></i> Keluhan Fasilitas
                </a>
                <a href="/pemilik/keuangan" class="nav-link {{ request()->is('pemilik/keuangan*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2 me-2"></i> Buku Kas Keuangan
                </a>
                <a href="/pemilik/pengaturan" class="nav-link {{ request()->is('pemilik/pengaturan*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill me-2"></i> Pengaturan & Info
                </a>
            </nav>

            <div class="pt-3 border-top border-secondary border-opacity-25 mt-auto">
                <div class="d-flex align-items-center gap-2 px-2 mb-3">
                    <div class="rounded-circle bg-success text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.85rem;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="small text-white fw-semibold text-truncate">{{ Auth::user()->name }}</div>
                        <div class="small text-secondary text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3 fw-semibold">
                        <i class="bi bi-box-arrow-left me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Area -->
    <div class="main-content">
        <header class="topbar px-3 px-md-4 py-2 py-md-3 d-flex justify-content-between align-items-center gap-2 sticky-top">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-success btn-sm d-lg-none rounded-3 px-2 py-1 d-flex align-items-center gap-1 flex-shrink-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                    <span class="small fw-semibold">Menu</span>
                </button>
                <h5 class="fw-bold mb-0 page-heading">@yield('page_title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <span class="badge bg-primary-subtle text-primary px-2 px-md-3 py-2 rounded-pill fw-semibold d-none d-sm-inline-block">
                    <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}
                </span>
            </div>
        </header>

        <main class="p-3 p-md-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 small" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger rounded-4 shadow-sm border-0 small">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Ubah tabel jadi Kartu Vertikal Rapi di HP & bungkus isi multi-baris agar tetap rata kanan vertikal
    document.querySelectorAll('table.table').forEach(table => {
        const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.innerText.trim());
        if (headers.length > 0) {
            table.classList.add('mobile-cards');
            table.querySelectorAll('tbody tr').forEach(tr => {
                tr.querySelectorAll('td').forEach((td, idx) => {
                    if (!td.hasAttribute('colspan') && headers[idx]) {
                        td.setAttribute('data-label', headers[idx]);
                        const wrapper = document.createElement('div');
                        wrapper.className = 'mobile-cell-val';
                        while (td.firstChild) {
                            wrapper.appendChild(td.firstChild);
                        }
                        td.appendChild(wrapper);
                    }
                });
            });
        }
    });

    // 2. Satukan scroll nama hari & kotak tanggal kalender di HP agar tetap sejajar
    const firstCalGrid = document.querySelector('.calendar-grid');
    if (firstCalGrid && firstCalGrid.parentElement) {
        const calGrids = firstCalGrid.parentElement.querySelectorAll('.calendar-grid');
        if (calGrids.length >= 2) {
            const scrollBox = document.createElement('div');
            scrollBox.className = 'calendar-scroll-box';
            firstCalGrid.parentNode.insertBefore(scrollBox, firstCalGrid);
            calGrids.forEach(grid => scrollBox.appendChild(grid));
        }
    }

    // 3. Otomatis format titik ribuan (1.000) pada kolom input nominal/harga
    const namaKolomRupiah = [
        'harga_bulanan',
        'uang_deposit',
        'biaya_perbaikan',
        'nominal',
        'denda_per_hari'
    ];

    const selector = namaKolomRupiah.map(nama => `input[name="${nama}"]`).join(', ');
    const inputsRupiah = document.querySelectorAll(selector);

    const formatTitik = (nilai) => {
        const bersih = String(nilai).replace(/\.00$/, '').replace(/\D/g, '');
        return bersih ? new Intl.NumberFormat('id-ID').format(bersih) : '';
    };

    inputsRupiah.forEach(input => {
        input.type = 'text';
        input.inputMode = 'numeric';

        if (input.value) {
            input.value = formatTitik(input.value);
        }

        input.addEventListener('input', function () {
            this.value = formatTitik(this.value);
        });
    });

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function () {
            form.querySelectorAll(selector).forEach(input => {
                input.value = input.value.replace(/\./g, '');
            });
        });
    });
});
</script>
</body>
</html>