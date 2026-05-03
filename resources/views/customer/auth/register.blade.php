{{-- resources/views/customer/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Ekspedisi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 50px 0;
            font-family: 'Poppins', sans-serif;
        }
        .register-card {
            background: white;
            border-radius: 30px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            max-width: 500px;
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
        .btn-register {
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
        .btn-register:hover {
            background: #cc0010;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #e60012;
            text-decoration: none;
            font-weight: 600;
        }
        .phone-input-group {
            position: relative;
        }
        .phone-prefix {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            z-index: 10;
        }
        .phone-input-group input {
            padding-left: 50px;
        }
        .alert {
            border-radius: 12px;
        }
        
        /* Button Google Style */
        .google-register {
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
            margin-top: 15px;
        }
        .google-register:hover {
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
            color: #5f6368;
        }
        .google-arrow {
            color: #5f6368;
            font-size: 14px;
        }
        .google-register:hover .google-arrow {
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
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="register-card">
                    <div class="logo">
                        <i class="fas fa-truck"></i>
                        <h3>Daftar Akun</h3>
                        <p class="text-muted small">Isi data untuk mendaftar</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('customer.register') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            <small class="text-muted">Masukkan email aktif untuk verifikasi OTP</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                            <div class="phone-input-group">
                                <span class="phone-prefix">+62</span>
                                <input type="text" name="phone" class="form-control" placeholder="81234567890" value="{{ old('phone') }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn-register">
                            <i class="fas fa-user-plus me-2"></i> Daftar
                        </button>
                    </form>

                    <div class="login-link">
                        <p>Sudah punya akun? <a href="{{ route('customer.login') }}">Login disini</a></p>
                        <small class="text-muted">Mendaftar berarti Anda setuju dengan <a href="#">syarat layanan</a> dan <a href="#">kebijakan privasi</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>