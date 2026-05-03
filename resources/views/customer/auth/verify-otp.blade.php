{{-- resources/views/customer/auth/verify-otp.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Ekspedisi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e60012 0%, #b8000e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .otp-card {
            background: white;
            border-radius: 30px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 450px;
            margin: 0 auto;
        }
        .otp-inputs {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin: 30px 0;
        }
        .otp-input {
            width: 55px;
            height: 65px;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
        }
        .otp-input:focus {
            border-color: #e60012;
            outline: none;
        }
        .btn-verify {
            background: #e60012;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            width: 100%;
        }
        .btn-verify:hover {
            background: #cc0010;
        }
        .resend-link {
            margin-top: 20px;
        }
        .resend-link a {
            color: #e60012;
            text-decoration: none;
        }
        .countdown {
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="otp-card">
                    <i class="fas fa-envelope fa-4x" style="color:#e60012;"></i>
                    <h4 class="mt-3">Verifikasi Email</h4>
                    <p class="text-muted">Kami telah mengirimkan kode verifikasi ke email terdaftar</p>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('warning'))
                        <div class="alert alert-warning">{{ session('warning') }}</div>
                    @endif

                    <form action="{{ route('customer.verify-otp', ['phone' => $phone]) }}" method="POST" id="otpForm">
                        @csrf
                        <div class="otp-inputs">
                            <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                            <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                            <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                            <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                            <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                            <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                        </div>
                        <input type="hidden" name="otp" id="otpValue">
                        <button type="submit" class="btn-verify">Verifikasi</button>
                    </form>

                    <div class="resend-link">
                        <p class="countdown" id="countdown">Kirim ulang kode dalam <span id="timer">60</span> detik</p>
                        <a href="#" id="resendBtn" style="display: none;" onclick="resendOtp()">Kirim ulang kode ke email</a>
                    </div>
                    
                    <hr class="mt-4">
                    <p class="text-muted small mb-0">
                        <i class="fas fa-info-circle"></i> Cek folder Spam/Junk jika email tidak masuk
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto focus OTP inputs
        const inputs = document.querySelectorAll('.otp-input');
        inputs.forEach((input, index) => {
            input.addEventListener('keyup', (e) => {
                if (e.target.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
                if (e.key === 'Backspace' && index > 0 && !e.target.value) {
                    inputs[index - 1].focus();
                }
                let otp = '';
                inputs.forEach(inp => otp += inp.value);
                document.getElementById('otpValue').value = otp;
            });
        });

        let timeLeft = 60;
        const timerElement = document.getElementById('timer');
        const resendBtn = document.getElementById('resendBtn');
        const countdownElement = document.getElementById('countdown');

        const timer = setInterval(() => {
            if (timeLeft <= 0) {
                clearInterval(timer);
                countdownElement.style.display = 'none';
                resendBtn.style.display = 'inline-block';
            } else {
                timeLeft--;
                timerElement.textContent = timeLeft;
            }
        }, 1000);

        function resendOtp() {
            const phone = '{{ $phone }}';
            fetch('{{ route("customer.resend-otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ phone: phone })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    timeLeft = 60;
                    countdownElement.style.display = 'block';
                    resendBtn.style.display = 'none';
                    const newTimer = setInterval(() => {
                        if (timeLeft <= 0) {
                            clearInterval(newTimer);
                            countdownElement.style.display = 'none';
                            resendBtn.style.display = 'inline-block';
                        } else {
                            timeLeft--;
                            timerElement.textContent = timeLeft;
                        }
                    }, 1000);
                    alert('Kode OTP telah dikirim ulang ke email Anda');
                } else {
                    alert('Gagal mengirim ulang kode: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan, silakan coba lagi');
            });
        }
    </script>
</body>
</html>