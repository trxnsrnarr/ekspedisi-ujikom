{{-- resources/views/customer/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Customer - Ekspedisi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }
        .login-card {
            background: white;
            border-radius: 30px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 450px;
            margin: 0 auto;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo i {
            font-size: 60px;
            color: #e60012;
        }
        .logo h3 {
            font-weight: 700;
            color: #e60012;
            margin-top: 10px;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #e0e0e0;
        }
        .form-control:focus {
            border-color: #e60012;
            box-shadow: 0 0 0 2px rgba(230,0,18,0.1);
        }
        .btn-login {
            background: #e60012;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            font-size: 16px;
        }
        .btn-login:hover {
            background: #cc0010;
        }
        
        /* Button Google Style Baru - Seperti di Gambar */
        .google-login {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 10px 16px;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
        }
        .google-login:hover {
            background: #f8f9fa;
            border-color: #e60012;
        }
        .google-icon {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .google-icon i {
            font-size: 20px;
            color: #4285F4;
        }
        .google-icon span {
            font-size: 14px;
            font-weight: 500;
            color: #0b0b0b;
        }
        .google-arrow {
            color: #5f6368;
            font-size: 14px;
        }
        .google-login:hover .google-arrow {
            transform: translateX(5px);
            transition: 0.3s;
        }
        
        .divider {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e0e0e0;
        }
        .divider span {
            background: white;
            padding: 0 15px;
            position: relative;
            color: #999;
            font-size: 14px;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
        }
        .register-link a {
            color: #e60012;
            text-decoration: none;
            font-weight: 600;
        }
        .alert {
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card">
                    <div class="logo">
                        <i class="fas fa-truck"></i>
                        <h3>EkspedisiOnline</h3>
                        <p class="text-muted small">Layanan Pengiriman Terpercaya</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('customer.login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email atau No. Telepon</label>
                            <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" 
                                   placeholder="contoh: user@email.com atau 08123456789" value="{{ old('login') }}" required>
                            @error('login')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i> Login
                        </button>
                    </form>

                    <div class="divider">
                        <span>atau</span>
                    </div>

                    <!-- Button Google Login Style Baru -->
                    <a href="{{ route('customer.google.redirect') }}" class="google-login justify-content-center">
                        <div class="google-icon">
                            <i class="fab fa-google"></i>
                            <span>Google Login</span>
                        </div>
                    </a>

                    <div class="register-link">
                        <p>Belum punya akun? <a href="{{ route('customer.register') }}">Daftar sekarang</a></p>
                        <small class="text-muted">Login berarti Anda setuju dengan <a href="#">syarat layanan</a> dan <a href="#">kebijakan privasi</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>