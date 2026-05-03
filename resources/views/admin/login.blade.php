<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Ekspedisi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', 'Poppins', sans-serif;
        }
        .login-card {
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
        .logo p {
            font-size: 13px;
            color: #666;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #e60012;
            box-shadow: 0 0 0 3px rgba(230,0,18,0.1);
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
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #cc0010;
            transform: translateY(-2px);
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
        .role-badge {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .role-badge span {
            font-size: 11px;
            padding: 4px 12px;
            border-radius: 20px;
            background: #f0f0f0;
            color: #666;
        }
        .role-badge .admin { background: #e60012; color: white; }
        .role-badge .manager { background: #f59e0b; color: white; }
        .role-badge .cashier { background: #10b981; color: white; }
        .role-badge .courier { background: #3b82f6; color: white; }
        .alert {
            border-radius: 12px;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link a:hover {
            color: #e60012;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card">
                    <div class="logo">
                        <i class="fas fa-chart-line"></i>
                        <h3>Admin Panel</h3>
                        <p>EkspedisiOnline Management System</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('admin.login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="admin@ekspedisi.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="********" required>
                        </div>
                        <button type="submit" class="btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i> Login sebagai Admin
                        </button>
                    </form>

                    <div class="divider">
                        <span>Akses Berdasarkan Role</span>
                    </div>

                    <div class="back-link">
                        <a href="{{ route('customer.login') }}">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Login Customer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>