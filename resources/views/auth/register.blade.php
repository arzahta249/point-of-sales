<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Sales — TitikJual POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top left, #1e3a8a, #0f172a 65%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
        }
        .reg-card {
            width: 100%;
            max-width: 460px;
            border-radius: 20px;
            border: 0;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35);
            overflow: hidden;
            background: #fff;
        }
        .reg-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            padding: 1.75rem 2rem;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="reg-card">
        <div class="reg-header">
            <h4 class="text-white fw-bold mb-1"><i class="bi bi-person-plus-fill me-2 text-info"></i>Daftar Akun Sales</h4>
            <p class="text-white-50 small mb-0">TitikJual Point of Sale</p>
        </div>
        <div class="card-body p-4">
            <div class="alert alert-warning py-2 px-3 small border-0 mb-3">
                <i class="bi bi-shield-exclamation me-1"></i>
                Akun <strong>Sales / Kasir</strong> yang didaftarkan memerlukan <strong>persetujuan Admin</strong> sebelum dapat digunakan untuk login.
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                           class="form-control @error('nama') is-invalid @enderror" placeholder="Nama lengkap Anda" autofocus required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror" placeholder="username_unik" required>
                    <div class="form-text">Hanya huruf, angka, strip (-), dan underscore (_).</div>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation"
                               class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold">
                        <i class="bi bi-person-check-fill me-2"></i>Ajukan Pendaftaran Sales
                    </button>
                </div>

                <div class="text-center border-top pt-3 small">
                    Sudah punya akun Sales? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
