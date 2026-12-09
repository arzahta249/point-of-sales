<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internal Access — TitikJual POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top right, #1e293b 0%, #090d16 70%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .admin-card {
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            overflow: hidden;
            background: #fff;
        }
        .admin-header {
            background: linear-gradient(135deg, #090d16 0%, #1e293b 100%);
            padding: 2rem;
            text-align: center;
        }
        .shield-badge {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: linear-gradient(135deg, #dc2626, #f59e0b);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.6rem;
            box-shadow: 0 8px 20px rgba(220, 38, 38, 0.35);
            margin-bottom: 0.75rem;
        }
    </style>
</head>
<body>
    <div class="admin-card">
        <div class="admin-header">
            <div class="shield-badge">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h4 class="text-white fw-bold mb-1">Portal Internal</h4>
            <p class="text-white-50 small mb-0">Akses Khusus Administrator &amp; Pemilik</p>
        </div>
        <div class="card-body p-4">
            @if($errors->any())
                <div class="alert alert-danger border-0 py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person-badge"></i></span>
                        <input type="text" name="username" value="{{ old('username') }}"
                               class="form-control @error('username') is-invalid @enderror"
                               placeholder="Username internal" autofocus required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" required>
                    </div>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-dark btn-lg fw-bold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Portal Internal
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
