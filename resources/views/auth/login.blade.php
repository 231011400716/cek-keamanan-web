<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kosan Piko</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top right, #065f46 0%, #0b1324 55%, #090d16 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .login-card {
            max-width: 900px;
            width: 100%;
            border: none;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.55);
        }
        .brand-side {
            background: linear-gradient(155deg, #10b981 0%, #047857 100%);
            color: #fff;
        }
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            font-weight: 600;
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 8px 22px rgba(16, 185, 129, 0.45);
        }
        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.2);
        }
    </style>
</head>
<body class="p-3">
    <div class="card login-card bg-white">
        <div class="row g-0">
            <div class="col-md-5 brand-side p-4 p-md-5 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge bg-white text-success rounded-pill px-3 py-2 fw-bold mb-3 shadow-sm">
                        <i class="bi bi-houses-fill me-1"></i> Kosan Piko
                    </span>
                    <h3 class="fw-bold mb-3">Kelola Kosan Lebih Tertata & Transparan</h3>
                    <p class="small text-white-50 mb-0" style="line-height: 1.6;">
                        Pantau jatuh tempo sewa tiap penghuni secara visual, perhitungan denda otomatis, tiket keluhan fasilitas, hingga laporan kas Kosan Piko dalam satu sistem.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-top border-white border-opacity-25 small text-white-50">
                </div>
            </div>

            <div class="col-md-7 p-4 p-md-5">
                <h4 class="fw-bold text-dark mb-1">Selamat Datang di Kosan Piko</h4>
                <p class="text-muted small mb-4">Silakan masuk menggunakan akun Pemilik atau Penghuni Kos.</p>

                @if($errors->any())
                    <div class="alert alert-danger small py-2 rounded-3">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="/login" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope text-success"></i></span>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="contoh@kos.com" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock text-success"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat sesi login saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 rounded-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>