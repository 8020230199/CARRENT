<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login {{ ucfirst($type) }} - Carrent Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            overflow: hidden;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 50px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8);
            position: relative;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            border-radius: 24px;
            z-index: -1;
        }

        .accent-color {
            color: {{ $type == 'admin' ? '#ff4d4d' : '#ffc107' }};
        }

        .btn-custom {
            background-color: {{ $type == 'admin' ? '#ff4d4d' : '#ffc107' }};
            color: #000;
            font-weight: 700;
            border-radius: 12px;
            padding: 14px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px {{ $type == 'admin' ? 'rgba(255, 77, 77, 0.3)' : 'rgba(255, 193, 7, 0.3)' }};
            background-color: #fff;
            color: #000;
        }

        .form-label {
            color: #888;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 14px 18px;
            border-radius: 12px;
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: {{ $type == 'admin' ? '#ff4d4d' : '#ffc107' }};
            color: white;
            box-shadow: 0 0 0 4px {{ $type == 'admin' ? 'rgba(255, 77, 77, 0.1)' : 'rgba(255, 193, 7, 0.1)' }};
        }

        .back-home {
            text-decoration: none;
            color: #555;
            font-size: 0.85rem;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
        }

        .back-home:hover {
            color: #ffc107;
        }

        .alert-luxury {
            background: rgba(255, 77, 77, 0.1);
            border: 1px solid rgba(255, 77, 77, 0.2);
            color: #ffb3b3;
            border-radius: 12px;
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

    <div class="login-card text-center">
        <div class="mb-5">
            <h1 class="fw-bold mb-0" style="letter-spacing: -1px;">CAR<span class="accent-color">RENT</span></h1>
            <div class="d-flex justify-content-center align-items-center mt-2">
                <div style="height: 1px; width: 30px; background: #333;"></div>
                <span class="mx-3 text-secondary small text-uppercase tracking-widest" style="font-size: 0.65rem;">
                    Luxury Experience
                </span>
                <div style="height: 1px; width: 30px; background: #333;"></div>
            </div>
        </div>

        <h4 class="fw-bold mb-1">Welcome Back</h4>
        <p class="text-secondary small mb-4">
            Silakan masukkan data untuk akses <span class="accent-color text-capitalize">{{ $type }}</span>
        </p>

        <form action="{{ route('login.post', $type) }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="alert alert-luxury py-3 mb-4 d-flex align-items-center">
                    <i class="fas fa-exclamation-circle me-3"></i>
                    <div class="text-start">{{ $errors->first() }}</div>
                </div>
            @endif

            <div class="mb-4 text-start">
                <label class="form-label">
                    {{ $type == 'admin' ? 'Email Address' : 'Nama Lengkap Anda' }}
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-0 text-secondary pe-0">
                        <i class="fas {{ $type == 'admin' ? 'fa-envelope' : 'fa-user-tag' }}"></i>
                    </span>
                    <input type="{{ $type == 'admin' ? 'email' : 'text' }}" name="email" class="form-control"
                        placeholder="{{ $type == 'admin' ? 'admin@luxury.com' : 'Contoh: Agus Salim' }}"
                        value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            @if ($type == 'admin')
                <div class="mb-4 text-start">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 text-secondary pe-0">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
            @else
                <input type="hidden" name="password" value="client_no_password">
            @endif

            <button type="submit" class="btn btn-custom w-100 mt-2 mb-4">
                {{ $type == 'admin' ? 'Sign In Admin' : 'Lanjut Pilih Mobil' }}
            </button>
        </form>

        <div class="mt-2 pt-3 border-top border-secondary border-opacity-10">
            <a href="{{ route('home') }}" class="back-home">
                <i class="fas fa-long-arrow-alt-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
