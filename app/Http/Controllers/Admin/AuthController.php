<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Shipment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }
    
    // Proses login admin
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
            return redirect()->intended('/admin/dashboard');
        }
        
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // app/Http/Controllers/Admin/AuthController.php
    public function dashboard()
    {
        $user = Auth::guard('admin')->user();
        
        $stats = [
            'total_shipments' => \App\Models\Shipment::count(),
            'total_revenue' => \App\Models\Shipment::where('payment_status', 'paid')->sum('total_price'),
            'active_shipments' => \App\Models\Shipment::whereIn('status', ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery'])->count(),
            'total_customers' => \App\Models\Customer::count(),
        ];
        
        return view('admin.dashboard', compact('user', 'stats'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }

    private function getStats($role)
    {
        
        $stats = [];
        
        if (in_array($role, ['admin', 'manager'])) {
            $stats['total_shipments'] = Shipment::count();
            $stats['total_customers'] = Customer::count();
            $stats['total_revenue'] = Shipment::where('payment_status', 'paid')->sum('total_price');
            $stats['pending_payments'] = Shipment::where('payment_status', 'unpaid')->count();
            $stats['active_shipments'] = Shipment::whereIn('status', ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery'])->count();
            $stats['delivered_today'] = Shipment::whereDate('actual_delivery_date', today())->count();
        }
        
        if ($role == 'cashier') {
            $stats['pending_payments'] = Shipment::where('payment_status', 'unpaid')->count();
            $stats['today_payments'] = Shipment::whereDate('paid_at', today())->count();
            $stats['total_revenue_today'] = Shipment::whereDate('paid_at', today())->where('payment_status', 'paid')->sum('total_price');
        }
        
        if ($role == 'courier') {
            $courierId = Auth::guard('admin')->id();
            $stats['my_deliveries'] = Shipment::where('courier_id', $courierId)->count();
            $stats['pending_deliveries'] = Shipment::where('status', 'out_for_delivery')->count();
            $stats['completed_today'] = Shipment::where('courier_id', $courierId)->whereDate('actual_delivery_date', today())->count();
        }
        
        return $stats;
    }
    
}