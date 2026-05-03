{{-- resources/views/customer/auth/google-accounts.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Akun Google - Ekspedisi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .accounts-card {
            background: white;
            border-radius: 30px;
            padding: 30px;
            max-width: 400px;
            margin: 0 auto;
        }
        .account-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 8px;
        }
        .account-item:hover {
            background: #f5f5f5;
        }
        .account-avatar {
            width: 48px;
            height: 48px;
            background: #e60012;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        .account-info h6 {
            margin-bottom: 4px;
            font-weight: 600;
        }
        .account-info p {
            margin-bottom: 0;
            font-size: 12px;
            color: #666;
        }
        .btn-add {
            background: none;
            border: none;
            color: #e60012;
            font-weight: 600;
            margin-top: 15px;
            width: 100%;
            padding: 12px;
        }
        .btn-add:hover {
            background: #f5f5f5;
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="accounts-card">
        <div class="text-center mb-4">
            <i class="fab fa-google fa-3x" style="color:#e60012;"></i>
            <h5 class="mt-2">Pilih akun</h5>
            <p class="text-muted small">untuk melanjutkan ke EkspedisiOnline</p>
        </div>

        <div class="account-list">
            <div class="account-item" onclick="selectAccount('Nisrina Kenzura', 'nnisrinakenzura@gmail.com')">
                <div class="account-avatar">NK</div>
                <div class="account-info">
                    <h6>Nisrina Kenzura</h6>
                    <p>nnisrinakenzura@gmail.com</p>
                </div>
            </div>
            <div class="account-item" onclick="selectAccount('Shafna Wida Fakhira', 'shafna@email.com')">
                <div class="account-avatar">SW</div>
                <div class="account-info">
                    <h6>Shafna Wida Fakhira</h6>
                    <p>shafna@email.com</p>
                </div>
            </div>
            <div class="account-item" onclick="selectAccount('Budi Santoso', 'budi@email.com')">
                <div class="account-avatar">BS</div>
                <div class="account-info">
                    <h6>Budi Santoso</h6>
                    <p>budi@email.com</p>
                </div>
            </div>
        </div>

        <div class="text-center">
            <button class="btn-add" onclick="showAddAccount()">
                <i class="fas fa-plus-circle"></i> Tambah akun lain
            </button>
        </div>

        <form id="googleForm" action="{{ route('customer.google.callback') }}" method="POST">
            @csrf
            <input type="hidden" name="email" id="selectedEmail">
            <input type="hidden" name="name" id="selectedName">
        </form>
    </div>

    <script>
        function selectAccount(name, email) {
            document.getElementById('selectedName').value = name;
            document.getElementById('selectedEmail').value = email;
            document.getElementById('googleForm').submit();
        }

        function showAddAccount() {
            alert('Silakan buat akun Google terlebih dahulu');
        }
    </script>
</body>
</html>