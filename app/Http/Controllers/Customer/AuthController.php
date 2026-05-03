<?php
// app/Http/Controllers/Customer/AuthController.php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\OtpCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLoginForm()
    {
        return view('customer.auth.login');
    }

    // Proses login dengan email/phone + password
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $login = $request->login;
        $password = $request->password;

        // Cek apakah login menggunakan email atau phone
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        
        if (Auth::guard('customer')->attempt([$field => $login, 'password' => $password])) {
            return redirect()->route('customer.dashboard')->with('success', 'Selamat datang kembali!');
        }

        return redirect()->back()->with('error', 'Email/No Telepon atau password salah');
    }

    // Tampilkan halaman register
    public function showRegisterForm()
    {
        return view('customer.auth.register');
    }

    // Proses register dengan OTP via EMAIL
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:customers',
            'phone' => 'required|string|max:15|unique:customers',
            'password' => 'required|min:6|confirmed',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Generate OTP
        $otp = rand(100000, 999999);
        
        // Simpan data sementara ke session
        session(['register_data' => [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'address' => $request->address,
            'city' => $request->city,
            'otp' => $otp
        ]]);

        // Simpan OTP ke database
        OtpCode::updateOrCreate(
            ['phone' => $request->phone],
            ['code' => $otp, 'expires_at' => now()->addMinutes(5)]
        );

        // KIRIM OTP VIA EMAIL
        try {
            Mail::raw("Kode OTP Anda untuk verifikasi registrasi Ekspedisi Online adalah: {$otp}\n\nKode ini berlaku 5 menit.\nJangan berikan kode ini kepada siapapun.", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Kode Verifikasi Registrasi - Ekspedisi Online');
            });
            
            return redirect()->route('customer.verify-otp', ['phone' => $request->phone])
                             ->with('success', 'Kode OTP telah dikirim ke email ' . $request->email);
        } catch (\Exception $e) {
            // Jika email gagal, tampilkan OTP di web (fallback)
            return redirect()->route('customer.verify-otp', ['phone' => $request->phone])
                             ->with('warning', 'Gagal mengirim email, tapi kode OTP Anda adalah: ' . $otp)
                             ->with('otp_fallback', $otp);
        }
    }

    // Tampilkan halaman verifikasi OTP
    public function showVerifyOtp($phone)
    {
        return view('customer.auth.verify-otp', compact('phone'));
    }

    // Proses verifikasi OTP
    public function verifyOtp(Request $request, $phone)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $otpCode = OtpCode::where('phone', $phone)
                          ->where('code', $request->otp)
                          ->where('expires_at', '>', now())
                          ->first();

        if (!$otpCode) {
            return redirect()->back()->with('error', 'Kode OTP tidak valid atau sudah kadaluarsa');
        }

        // Ambil data dari session
        $registerData = session('register_data');
        
        if (!$registerData) {
            return redirect()->route('customer.register')->with('error', 'Sesi registrasi berakhir, silakan daftar ulang');
        }

        // Buat customer baru
        $customer = Customer::create([
            'name' => $registerData['name'],
            'email' => $registerData['email'],
            'phone' => $registerData['phone'],
            'password' => $registerData['password'],
            'address' => $registerData['address'],
            'city' => $registerData['city'],
        ]);

        // Hapus OTP
        $otpCode->delete();
        
        // Hapus session
        session()->forget('register_data');

        // Login otomatis
        Auth::guard('customer')->login($customer);

        return redirect()->route('customer.dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    // Kirim ulang OTP via EMAIL
    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'No telepon tidak valid']);
        }

        $registerData = session('register_data');
        if (!$registerData) {
            return response()->json(['success' => false, 'message' => 'Sesi berakhir, silakan daftar ulang']);
        }

        $otp = rand(100000, 999999);
        
        OtpCode::updateOrCreate(
            ['phone' => $request->phone],
            ['code' => $otp, 'expires_at' => now()->addMinutes(5)]
        );

        // Update OTP di session
        $registerData['otp'] = $otp;
        session(['register_data' => $registerData]);

        // Kirim ulang OTP via EMAIL
        try {
            Mail::raw("Kode OTP baru Anda untuk verifikasi registrasi Ekspedisi Online adalah: {$otp}\n\nKode ini berlaku 5 menit.\nJangan berikan kode ini kepada siapapun.", function ($message) use ($registerData) {
                $message->to($registerData['email'])
                        ->subject('Kode Verifikasi Registrasi - Ekspedisi Online (Kirim Ulang)');
            });
            
            return response()->json(['success' => true, 'message' => 'Kode OTP telah dikirim ulang ke email']);
        } catch (\Exception $e) {
            return response()->json(['success' => true, 'message' => 'Kode OTP: ' . $otp, 'otp' => $otp]);
        }
    }

    // Login dengan Google
    public function redirectToGoogle()
    {
        return view('customer.auth.google-accounts');
    }

    // Proses login dengan Google
    public function handleGoogleCallback(Request $request)
    {
        $email = $request->query('email');
        $name = $request->query('name');
        
        if (!$email || !$name) {
            return redirect()->route('customer.login')->with('error', 'Gagal login dengan Google');
        }

        $customer = Customer::where('email', $email)->first();

        if (!$customer) {
            $customer = Customer::create([
                'name' => $name,
                'email' => $email,
                'phone' => '',
                'password' => Hash::make(uniqid() . rand(1000, 9999)),
                'email_verified_at' => now(),
            ]);
        }

        Auth::guard('customer')->login($customer);

        return redirect()->route('customer.dashboard')->with('success', 'Login berhasil!');
    }

    // Logout
    public function logout()
    {
        Auth::guard('customer')->logout();
        return redirect()->route('customer.login')->with('success', 'Anda telah logout');
    }
}