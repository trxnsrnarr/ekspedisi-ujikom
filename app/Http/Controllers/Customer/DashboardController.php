<?php
// app/Http/Controllers/Customer/DashboardController.php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Helpers\NotificationHelper;
use App\Models\Shipment;
use App\Models\Branch;
use App\Models\Rate;
use App\Models\Customer;
use App\Models\Province;
use App\Models\City;
use App\Models\District;
use App\Models\CourierRate;
use App\Models\AddressBook; 
use App\Models\Tracking;
use App\Models\ShipmentItem;
use App\Models\Payment;
use App\Models\CancelRequest;
use App\Models\Faq;
use App\Models\Notification;
use App\Models\Carousel;
use App\Models\Logo;
use App\Models\AboutUs;
use App\Models\ContactInfo;
use App\Models\HeroSection;
use App\Models\ContactMessage;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class DashboardController extends Controller
{
public function index()
    {
        $customer = Auth::guard('customer')->user();
        $customerId = $customer->id;
        
        // ========== AMBIL DATA UNTUK WEBSITE (CAROUSEL, HERO, LOGO, DLL) ==========
        $hero = HeroSection::getActive();
        $carousels = Carousel::active()->ordered()->get();
        $logo = Logo::getLogo('logo_main');
        $logoWhite = Logo::getLogo('logo_white');
        $companyName = WebsiteSetting::where('key', 'company_name')->first()->value ?? 'EkspedisiOnline';
        $companyTagline = WebsiteSetting::where('key', 'company_tagline')->first()->value ?? '';
        
        // =====================================================
        // 1. TOTAL PENGIRIMAN (SEMUA)
        // =====================================================
        $totalShipments = Shipment::where(function($q) use ($customerId) {
                                    $q->where('sender_id', $customerId)
                                      ->orWhere('receiver_id', $customerId);
                                  })->count();
        
        // =====================================================
        // 2. TOTAL BELANJA - BERDASARKAN STATUS DARI TRACKING
        // =====================================================
        $allCustomerShipments = Shipment::with(['trackings' => function($q) {
                                    $q->orderBy('tracked_at', 'desc');
                                }])
                                ->where(function($q) use ($customerId) {
                                    $q->where('sender_id', $customerId)
                                      ->orWhere('receiver_id', $customerId);
                                })
                                ->get();
        
        $totalSpent = 0;
        foreach ($allCustomerShipments as $shipment) {
            $latestTracking = $shipment->trackings->first();
            $currentStatus = $latestTracking ? $latestTracking->status : $shipment->status;
            
            // Hitung hanya jika status BUKAN pending dan BUKAN cancelled
            if (!in_array($currentStatus, ['pending', 'cancelled', 'cancel_request'])) {
                $totalSpent += $shipment->total_price;
            }
        }
        
        // =====================================================
        // 3. BELUM DIBAYAR (payment_status = 'unpaid')
        // =====================================================
        $unpaidShipments = Shipment::where(function($q) use ($customerId) {
                                        $q->where('sender_id', $customerId)
                                            ->orWhere('receiver_id', $customerId);
                                    })
                                    ->where('payment_status', 'unpaid')
                                    ->where('status', 'pending')
                                    ->count();
        
        // =====================================================
        // 4. DALAM PROSES (status pengiriman BELUM selesai)
        // =====================================================
        $allShipments = Shipment::with(['trackings' => function($q) {
                            $q->orderBy('tracked_at', 'desc');
                        }])
                        ->where(function($q) use ($customerId) {
                            $q->where('sender_id', $customerId)
                              ->orWhere('receiver_id', $customerId);
                        })
                        ->get();
        
        $ongoingStatuses = ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery'];
        $activeCount = 0;
        
        foreach ($allShipments as $shipment) {
            // LEWATKAN YANG BELUM DIBAYAR
            if ($shipment->payment_status != 'paid') {
                continue;
            }
            
            $latestTracking = $shipment->trackings->first();
            $currentStatus = $latestTracking ? $latestTracking->status : $shipment->status;
            
            if (in_array($currentStatus, $ongoingStatuses)) {
                $activeCount++;
            }
        }
        $activeShipments = $activeCount;
        
        // =====================================================
        // LIST PENGIRIMAN TERBARU (5 data terbaru)
        // =====================================================
        $shipments = Shipment::with(['originBranch', 'destinationBranch', 'trackings' => function($q) {
                            $q->orderBy('tracked_at', 'desc');
                        }])
                        ->where(function($q) use ($customerId) {
                            $q->where('sender_id', $customerId)
                              ->orWhere('receiver_id', $customerId);
                        })
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
        
        // =====================================================
        // LIST PESANAN BELUM DIBAYAR
        // =====================================================
        $unpaidShipmentsList = Shipment::where(function($q) use ($customerId) {
                                       $q->where('sender_id', $customerId)
                                         ->orWhere('receiver_id', $customerId);
                                   })
                                   ->where('payment_status', 'unpaid')
                                   ->orderBy('created_at', 'desc')
                                   ->take(5)
                                   ->get();
        
        // Data lain untuk dashboard
        $rates = Rate::where('is_active', true)->take(6)->get();
        $branches = Branch::where('is_active', true)->get();
        $totalBranches = Branch::count();
        $totalCustomers = Customer::count();
        
        return view('customer.dashboard', compact(
            'customer',
            'totalShipments',
            'totalSpent',
            'activeShipments',
            'unpaidShipments',
            'shipments',
            'rates',
            'branches',
            'totalBranches',
            'totalCustomers',
            'unpaidShipmentsList',
            // Data website (baru)
            'hero',
            'carousels',
            'logo',
            'logoWhite',
            'companyName',
            'companyTagline'
        ));
    }
    
    // =====================================================
    // HALAMAN ABOUT US
    // =====================================================
    public function aboutUs()
    {
        $customer = Auth::guard('customer')->user();
        $about = AboutUs::getActive();
        $logo = Logo::getLogo('logo_main');
        $companyName = WebsiteSetting::where('key', 'company_name')->first()->value ?? 'EkspedisiOnline';
        
        return view('customer.about', compact('customer', 'about', 'logo', 'companyName'));
    }
    
    // =====================================================
    // HALAMAN CONTACT US
    // =====================================================
    public function contactUs()
    {
        $customer = Auth::guard('customer')->user();
        $contact = ContactInfo::getActive();
        $logo = Logo::getLogo('logo_main');
        $companyName = WebsiteSetting::where('key', 'company_name')->first()->value ?? 'EkspedisiOnline';
        
        return view('customer.contact', compact('customer', 'contact', 'logo', 'companyName'));
    }
    
    // =====================================================
    // STORE CONTACT MESSAGE
    // =====================================================
    public function storeContactMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:15',
            'subject' => 'required|string|max:200',
            'message' => 'required|string'
        ]);
        
        ContactMessage::create($request->all());
        
        // Kembali ke halaman sebelumnya dengan session success
        return redirect()->back()->with('success', 'Pesan Anda telah terkirim. Tim kami akan merespon dalam 1x24 jam.');
    }

    // =====================================================
    // DAFTAR PENGIRIMAN
    // =====================================================
    public function shipments()
    {
        $customer = Auth::guard('customer')->user();
        $shipments = Shipment::where('sender_id', $customer->id)
                            ->orWhere('receiver_id', $customer->id)
                            ->where('payment_status', 'paid')
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);
        
        return view('customer.shipments-list', compact('shipments'));
    }

    // =====================================================
    // FORM BUAT PENGIRIMAN (LAMA)
    // =====================================================
    public function createShipment()
    {
        $branches = Branch::where('is_active', true)->get();
        $cities = Rate::select('origin_city')->distinct()->pluck('origin_city');
        
        return view('customer.shipments.create', compact('branches', 'cities'));
    }

    // =====================================================
    // SIMPAN PENGIRIMAN (LAMA)
    // =====================================================
    public function storeShipment(Request $request)
    {
        $request->validate([
            'receiver_name' => 'required|string|max:50',
            'receiver_phone' => 'required|string|max:15',
            'receiver_address' => 'required|string',
            'receiver_city' => 'required|string',
            'origin_branch_id' => 'required|exists:branches,id',
            'destination_branch_id' => 'required|exists:branches,id',
            'item_name' => 'required|string',
            'total_weight' => 'required|numeric|min:0.1',
        ]);

        $receiver = Customer::firstOrCreate(
            ['phone' => $request->receiver_phone],
            [
                'name' => $request->receiver_name,
                'email' => 'temp_' . time() . '@temp.com',
                'password' => Hash::make('password'),
                'address' => $request->receiver_address,
                'city' => $request->receiver_city,
            ]
        );

        $originBranch = Branch::find($request->origin_branch_id);
        $destinationBranch = Branch::find($request->destination_branch_id);
        
        $rate = Rate::where('origin_city', $originBranch->city)
                    ->where('destination_city', $destinationBranch->city)
                    ->where('is_active', true)
                    ->first();

        if (!$rate) {
            return redirect()->back()->with('error', 'Tarif tidak ditemukan untuk rute tersebut');
        }

        $totalPrice = $rate->price_per_kg * $request->total_weight;

        $shipment = Shipment::create([
            'tracking_number' => $this->generateTrackingNumber(),
            'sender_id' => Auth::guard('customer')->id(),
            'receiver_id' => $receiver->id,
            'origin_branch_id' => $request->origin_branch_id,
            'destination_branch_id' => $request->destination_branch_id,
            'rate_id' => $rate->id,
            'total_weight' => $request->total_weight,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'shipment_date' => now(),
            'estimated_delivery_date' => now()->addDays($rate->estimated_days),
            'payment_status' => 'unpaid',
        ]);

        if (Schema::hasTable('shipment_items')) {
            ShipmentItem::create([
                'shipment_id' => $shipment->id,
                'item_name' => $request->item_name,
                'quantity' => 1,
                'weight' => $request->total_weight,
            ]);
        }

        if (Schema::hasTable('payments')) {
            Payment::create([
                'shipment_id' => $shipment->id,
                'amount' => $totalPrice,
                'payment_method' => 'cash',
                'payment_status' => 'pending',
            ]);
        }

        return redirect()->route('customer.shipments.show', $shipment->id)
                         ->with('success', 'Pengiriman berhasil dibuat! Silakan lakukan pembayaran');
    }

    // =====================================================
    // DETAIL PENGIRIMAN
    // =====================================================
    public function showShipment($id)
    {
        $customer = Auth::guard('customer')->user();
        $shipment = Shipment::with(['items', 'payment', 'trackings', 'originBranch', 'destinationBranch', 'sender', 'receiver'])
                            ->where(function($q) use ($customer) {
                                $q->where('sender_id', $customer->id)
                                  ->orWhere('receiver_id', $customer->id);
                            })
                            ->findOrFail($id);
        
        return view('customer.shipments.show', compact('shipment'));
    }

    // =====================================================
    // TRACKING PENGIRIMAN
    // =====================================================
    public function track(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        $customerId = $customer->id;
        
        if ($request->tracking_number) {
            $shipment = Shipment::with(['trackings', 'originBranch', 'destinationBranch', 'sender', 'receiver'])
                                ->where('tracking_number', $request->tracking_number)
                                ->where(function($q) use ($customerId) {
                                    $q->where('sender_id', $customerId)
                                      ->orWhere('receiver_id', $customerId);
                                })
                                ->first();
            
            if (!$shipment) {
                return redirect()->back()->with('error', 'Nomor resi tidak ditemukan');
            }
            
            return view('customer.track', compact('shipment', 'customer'));
        }
        
        $shipments = Shipment::with(['originBranch', 'destinationBranch'])
                             ->where('sender_id', $customerId)
                             ->orWhere('receiver_id', $customerId)
                             ->where('payment_status', 'paid')
                             ->orderBy('created_at', 'desc')
                             ->get();
        
        return view('customer.track', compact('shipments', 'customer'));
    }

    // =====================================================
    // PROFIL CUSTOMER
    // =====================================================
public function profile()
{
    $customer = Auth::guard('customer')->user();
    $customerId = $customer->id;
    
    // =====================================================
    // HITUNG STATISTIK SAMA KAYAK DI DASHBOARD
    // =====================================================
    
    // 1. TOTAL PENGIRIMAN
    $totalShipments = Shipment::where(function($q) use ($customerId) {
        $q->where('sender_id', $customerId)
          ->orWhere('receiver_id', $customerId);
    })->count();
    
    // 2. TOTAL BELANJA
    $allCustomerShipments = Shipment::with(['trackings' => function($q) {
        $q->orderBy('tracked_at', 'desc');
    }])
    ->where(function($q) use ($customerId) {
        $q->where('sender_id', $customerId)
          ->orWhere('receiver_id', $customerId);
    })
    ->get();
    
    $totalSpent = 0;
    foreach ($allCustomerShipments as $shipment) {
        $latestTracking = $shipment->trackings->first();
        $currentStatus = $latestTracking ? $latestTracking->status : $shipment->status;
        
        if (!in_array($currentStatus, ['pending', 'cancelled'])) {
            $totalSpent += $shipment->total_price;
        }
    }
    
    // 3. DALAM PROSES
    $ongoingStatuses = ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery'];
    $allShipments = Shipment::with(['trackings' => function($q) {
        $q->orderBy('tracked_at', 'desc');
    }])
    ->where(function($q) use ($customerId) {
        $q->where('sender_id', $customerId)
          ->orWhere('receiver_id', $customerId);
    })
    ->get();
    
    $activeCount = 0;
    foreach ($allShipments as $shipment) {
        if ($shipment->payment_status != 'paid') {
            continue;
        }
        $latestTracking = $shipment->trackings->first();
        $currentStatus = $latestTracking ? $latestTracking->status : $shipment->status;
        if (in_array($currentStatus, $ongoingStatuses)) {
            $activeCount++;
        }
    }
    $activeShipments = $activeCount;
    
    // 4. SELESAI
    $completedShipments = Shipment::where(function($q) use ($customerId) {
        $q->where('sender_id', $customerId)
          ->orWhere('receiver_id', $customerId);
    })->where('status', 'delivered')->count();
    
    return view('customer.profile', compact(
        'customer', 
        'totalShipments', 
        'totalSpent', 
        'activeShipments',
        'completedShipments'
    ));
}

public function updateProfile(Request $request)
{
    $customer = Auth::guard('customer')->user();
    
    // Jika hanya update foto
    if ($request->hasFile('photo')) {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $file = $request->file('photo');
        $filename = time() . '_' . $customer->id . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('customer_photos', $filename, 'public');
        $customer->photo = $path;
        $customer->save();
        
        return response()->json(['success' => true]);
    }
    
    // Jika update profil lengkap
    if ($request->update_profile_only) {
        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string',
        ]);
        
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->address = $request->address;
        $customer->save();
        
        return response()->json(['success' => true]);
    }
    
    return response()->json(['success' => false, 'message' => 'Tidak ada data yang diupdate'], 400);
}

    // =====================================================
    // ALAMAT CUSTOMER
    // =====================================================
    public function addresses()
    {
        $customer = Auth::guard('customer')->user();
        return view('customer.addresses', compact('customer'));
    }

    // =====================================================
    // SINGLE ORDER PAGE
    // =====================================================
    public function singleOrder()
    {
        $customer = Auth::guard('customer')->user();
        $branches = Branch::where('is_active', true)->get();
        $provinces = Province::all();
        $cities = City::all();
        $districts = District::all();
        $rates = Rate::where('is_active', true)->get();
        
        return view('customer.single-order', compact('customer', 'branches', 'provinces', 'cities', 'districts', 'rates'));
    }

// =====================================================
// PROSES SINGLE ORDER (MANUAL - TANPA MIDTRANS)
// =====================================================
public function storeOrder(Request $request)
{
    \Log::info('STORE ORDER - All request data:', $request->all());
    \Log::info('STORE ORDER - Files:', $request->allFiles());

    try {
        DB::beginTransaction();
        
        Log::info('Store order called', $request->all());
        
        // ========== CEK APAKAH DARI CASHIER (ADMIN) ==========
        $isFromCashier = false;
        $cashierUser = null;
        
        // Cek apakah request berasal dari admin yang login
        if (Auth::guard('admin')->check()) {
            $isFromCashier = true;
            $cashierUser = Auth::guard('admin')->user();
            Log::info('Order dibuat oleh cashier: ' . $cashierUser->name);
        }
        
        // Validasi (tetap sama)
        $validated = $request->validate([
            'sender_name' => 'required|string|max:50',
            'sender_phone' => 'required|string|max:15',
            'sender_address' => 'required|string',
            'receiver_name' => 'required|string|max:50',
            'receiver_phone' => 'required|string|max:15',
            'receiver_address' => 'nullable|string',
            'receiver_city_id' => 'required|exists:cities,id',
            'receiver_province_id' => 'required|exists:provinces,id',
            'receiver_district_id' => 'nullable|exists:districts,id',
            'sender_city_id' => 'required|exists:cities,id',
            'sender_province_id' => 'required|exists:provinces,id',
            'delivery_type' => 'required|in:pickup,dropoff',
            'service_type' => 'required|string',
            'total_weight' => 'required|numeric|min:0.1',
            'shipping_cost' => 'required|numeric',
            'item_name' => 'required|string',
            'receiver_delivery_option' => 'required|in:delivery,pickup_branch',
            'pickup_branch_id' => 'nullable|exists:branches,id',
            'payment_method' => 'required|in:cash,transfer,e-wallet',
        ]);
        
        $trackingNumber = $this->generateTrackingNumber();
        $totalPrice = $request->shipping_cost + ($request->courier_fee ?? 0);
        
        if ($request->is_insured) {
            $totalPrice += $totalPrice * 0.05;
        }
        
        // Ambil nama kota
        $senderCity = City::find($request->sender_city_id);
        $receiverCity = City::find($request->receiver_city_id);
        
        $originCityName = str_replace(['Kota ', 'Kabupaten '], '', $senderCity->name ?? 'Bogor');
        $destinationCityName = str_replace(['Kota ', 'Kabupaten '], '', $receiverCity->name ?? 'Jakarta');
        
        // Cari branch
        $originBranch = Branch::where('city', 'LIKE', '%' . $originCityName . '%')->first();
        $destinationBranch = Branch::where('city', 'LIKE', '%' . $destinationCityName . '%')->first();
        
        // Cari rate
        $rate = Rate::where('origin_city', $originCityName)
                    ->where('destination_city', $destinationCityName)
                    ->where('service_type', $request->service_type)
                    ->where('is_active', true)
                    ->first();
        
        if (!$rate) {
            $rate = Rate::where('origin_city', $originCityName)
                        ->where('destination_city', $destinationCityName)
                        ->where('is_active', true)
                        ->first();
        }
        
        // ========== TENTUKAN SENDER ID ==========
        $senderId = null;
        
        if ($isFromCashier) {
            // Jika dari cashier, cari atau buat customer baru
            $customer = Customer::where('phone', $request->sender_phone)->first();
            if (!$customer) {
                $customer = Customer::create([
                    'name' => $request->sender_name,
                    'email' => $request->sender_phone . '@temp.com',
                    'phone' => $request->sender_phone,
                    'password' => Hash::make('password'),
                    'address' => $request->sender_address,
                    'city_id' => $request->sender_city_id,
                    'province_id' => $request->sender_province_id,
                ]);
            }
            $senderId = $customer->id;
        } else {
            // Jika dari customer biasa
            $senderId = Auth::guard('customer')->id();
        }
        
        // Cari atau buat receiver
        $receiver = Customer::firstOrCreate(
            ['phone' => $request->receiver_phone],
            [
                'name' => $request->receiver_name,
                'email' => 'temp_' . time() . rand(1000, 9999) . '@temp.com',
                'password' => Hash::make('password'),
                'address' => $request->receiver_address ?? '',
                'city_id' => $request->receiver_city_id,
                'province_id' => $request->receiver_province_id,
            ]
        );
        
        // Buat shipment
        $shipment = new Shipment();
        $shipment->tracking_number = $trackingNumber;
        $shipment->sender_id = $senderId;
        $shipment->receiver_id = $receiver->id;
        $shipment->sender_name = $request->sender_name;
        $shipment->sender_phone = $request->sender_phone;
        $shipment->sender_address = $request->sender_address;
        $shipment->sender_province_id = $request->sender_province_id;
        $shipment->sender_city_id = $request->sender_city_id;
        $shipment->sender_district_id = $request->sender_district_id;
        $shipment->receiver_name = $request->receiver_name;
        $shipment->receiver_phone = $request->receiver_phone;
        $shipment->receiver_address = $request->receiver_address;
        $shipment->receiver_province_id = $request->receiver_province_id;
        $shipment->receiver_city_id = $request->receiver_city_id;
        $shipment->receiver_district_id = $request->receiver_district_id;
        $shipment->receiver_delivery_option = $request->receiver_delivery_option;
        $shipment->pickup_branch_id = $request->receiver_delivery_option == 'pickup_branch' ? $request->pickup_branch_id : null;
        
        $shipment->origin_branch_id = $originBranch ? $originBranch->id : null;
        $shipment->destination_branch_id = $destinationBranch ? $destinationBranch->id : null;
        
        $shipment->service_type = $request->service_type;
        $shipment->total_weight = $request->total_weight;
        $shipment->total_price = $totalPrice;
        $shipment->shipping_cost = $request->shipping_cost;
        $shipment->courier_fee = $request->courier_fee ?? 0;
        $shipment->is_insured = $request->is_insured ?? 0;
        $shipment->insurance_amount = $request->is_insured ? $totalPrice * 0.05 : 0;
        $shipment->item_name = $request->item_name;
        $shipment->item_category = $request->item_category;
        $shipment->package_type = $request->package_type;
        $shipment->quantity = $request->quantity ?? 1;
        $shipment->notes = $request->notes;
        $shipment->pickup_date = $request->pickup_date;
        $shipment->pickup_time = $request->pickup_time;
        $shipment->delivery_type = $request->delivery_type;
        $shipment->status = 'pending';
        $shipment->shipment_date = now();
        $shipment->estimated_delivery_date = $rate ? now()->addDays($rate->estimated_days) : now()->addDays(3);
        $shipment->payment_method = $request->payment_method;
        $shipment->payment_expired_at = now()->addHours(2);
        $shipment->rate_id = $rate ? $rate->id : null;
        
        // Upload foto barang jika ada
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $trackingNumber . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('shipment_photos', $filename, 'public');
            $shipment->photo = $path;
        }
        
        $shipment->save();
        
        // ========== BEDAKAN METODE PEMBAYARAN ==========
        if ($request->payment_method == 'cash') {
            $shipment->payment_status = 'paid';
            $shipment->paid_at = now();
            $shipment->payment_code = null;
            $shipment->payment_qr_code = null;
            $shipment->save();
            
            Tracking::create([
                'shipment_id' => $shipment->id,
                'status' => 'pending',
                'description' => 'Pesanan telah dibuat dengan pembayaran tunai, menunggu proses pickup',
                'location' => 'System',
                'tracked_at' => now()
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'tracking_number' => $trackingNumber,
                'shipment_id' => $shipment->id,
                'payment_status' => 'paid',
                'payment_method' => 'cash',
                'message' => 'Order berhasil!'
            ]);
        } else {
            $paymentCode = 'GP' . date('Ymd') . rand(1000, 9999);
            
            $shipment->payment_status = 'unpaid';
            $shipment->payment_code = $paymentCode;
            $shipment->payment_expired_at = now()->addHours(2);
            $shipment->payment_qr_code = asset('img/qris-nisrina.jpg');
            $shipment->save();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'tracking_number' => $trackingNumber,
                'shipment_id' => $shipment->id,
                'payment_status' => 'unpaid',
                'payment_method' => $request->payment_method,
                'payment_code' => $paymentCode,
                'payment_qr_code' => $shipment->payment_qr_code,
                'payment_expired_at' => $shipment->payment_expired_at->toDateTimeString(),
                'total_amount' => $totalPrice,
                'message' => 'Order berhasil, silakan lakukan pembayaran'
            ]);
        }
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal: ' . json_encode($e->errors())
        ], 422);
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Store order error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

    // =====================================================
    // KONFIRMASI PEMBAYARAN
    // =====================================================
    public function confirmPayment(Request $request)
    {
        $request->validate([
            'payment_token' => 'required',
            'payment_proof' => 'required|image|max:2048'
        ]);
        
        $shipment = Shipment::where('payment_token', $request->payment_token)->first();
        
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan']);
        }
        
        if ($shipment->payment_status == 'paid') {
            return response()->json(['success' => false, 'message' => 'Pesanan sudah dibayar']);
        }
        
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = time() . '_' . $shipment->tracking_number . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment_proofs', $filename, 'public');
            $shipment->payment_proof = $path;
        }
        
        $shipment->payment_status = 'paid';
        $shipment->paid_at = now();
        $shipment->save();
        
        Tracking::create([
            'shipment_id' => $shipment->id,
            'status' => 'pending',
            'description' => 'Pembayaran telah diterima, pesanan sedang diproses',
            'location' => 'System',
            'tracked_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi, pesanan akan segera diproses'
        ]);
    }

    // =====================================================
    // DAFTAR PESANAN BELUM DIBAYAR
    // =====================================================
public function unpaidShipments()
{
    $customer = Auth::guard('customer')->user();
    $customerId = $customer->id;
    
    // UPDATE OTOMATIS YANG SUDAH EXPIRED
    $expiredShipments = Shipment::where('payment_status', 'unpaid')
        ->where('status', 'pending')
        ->where('payment_expired_at', '<', now())
        ->get();
    
    foreach ($expiredShipments as $shipment) {
        $shipment->status = 'cancelled';
        $shipment->payment_status = 'expired';
        $shipment->save();
        
        Tracking::create([
            'shipment_id' => $shipment->id,
            'status' => 'cancelled',
            'description' => 'Pesanan dibatalkan otomatis karena melewati batas waktu pembayaran (2 jam)',
            'location' => 'System',
            'tracked_at' => now()
        ]);
    }
    
    // TAMPILKAN YANG BELUM EXPIRED
    $shipments = Shipment::with(['originBranch', 'destinationBranch', 'trackings' => function($q) {
                            $q->orderBy('tracked_at', 'desc');
                        }])
                        ->where(function($q) use ($customerId) {
                            $q->where('sender_id', $customerId)
                              ->orWhere('receiver_id', $customerId);
                        })
                        ->where('payment_status', 'unpaid')
                        ->where('status', 'pending')
                        ->where('payment_expired_at', '>', now())
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
    
    $title = 'Pesanan Belum Dibayar';
    $subtitle = 'Segera selesaikan pembayaran sebelum kadaluarsa';
    
    return view('customer.shipments-list', compact('shipments', 'customer', 'title', 'subtitle'));
}

// Method untuk cek dan update expired payments
private function checkAndUpdateExpiredPayments()
{
    // Cari shipment yang expired
    $expiredShipments = Shipment::where('payment_status', 'unpaid')
        ->where('status', 'pending')
        ->where('payment_expired_at', '<', now())
        ->get();
    
    foreach ($expiredShipments as $shipment) {
        $shipment->status = 'cancelled';
        $shipment->payment_status = 'expired';
        $shipment->save();
        
        Tracking::create([
            'shipment_id' => $shipment->id,
            'status' => 'cancelled',
            'description' => 'Pesanan dibatalkan otomatis karena melewati batas waktu pembayaran',
            'location' => 'System',
            'tracked_at' => now()
        ]);
    }
    
    return $expiredShipments->count();
}

    // =====================================================
    // GENERATE TRACKING NUMBER
    // =====================================================
    private function generateTrackingNumber()
    {
        $prefix = 'EXP';
        $date = date('Ymd');
        $random = rand(1000, 9999);
        $trackingNumber = $prefix . $date . $random;
        
        while (Shipment::where('tracking_number', $trackingNumber)->exists()) {
            $random = rand(1000, 9999);
            $trackingNumber = $prefix . $date . $random;
        }
        
        return $trackingNumber;
    }

    // =====================================================
    // HALAMAN KHUSUS (Pickup / Dropoff)
    // =====================================================
    public function pickup()
    {
        $customer = Auth::guard('customer')->user();
        $branches = Branch::where('is_active', true)->get();
        $provinces = Province::all();
        $cities = City::all();
        $districts = District::all();
        $rates = Rate::where('is_active', true)->get();
        
        $defaultDeliveryType = 'pickup';
        $pageTitle = 'Layanan Pickup - Jemput Paket';
        $pageSubtitle = 'Kurir akan menjemput paket Anda di lokasi';
        
        return view('customer.single-order', compact('customer', 'branches', 'provinces', 'cities', 'districts', 'rates', 'defaultDeliveryType', 'pageTitle', 'pageSubtitle'));
    }

    public function dropoff()
    {
        $customer = Auth::guard('customer')->user();
        $branches = Branch::where('is_active', true)->get();
        $provinces = Province::all();
        $cities = City::all();
        $districts = District::all();
        $rates = Rate::where('is_active', true)->get();
        
        $defaultDeliveryType = 'dropoff';
        $pageTitle = 'Layanan Dropoff - Kirim di Cabang';
        $pageSubtitle = 'Antar paket Anda ke cabang terdekat';
        
        return view('customer.single-order', compact('customer', 'branches', 'provinces', 'cities', 'districts', 'rates', 'defaultDeliveryType', 'pageTitle', 'pageSubtitle'));
    }

    // =====================================================
    // API ENDPOINTS
    // =====================================================
public function getTrackingData($id)
{
    try {
        $shipment = Shipment::with(['trackings' => function($q) {
            $q->orderBy('tracked_at', 'DESC');
        }, 'originBranch', 'destinationBranch', 'sender', 'receiver'])
        ->findOrFail($id);
        
        // Ambil status dari tracking terbaru
        $latestTracking = $shipment->trackings->first();
        $currentStatus = $latestTracking ? $latestTracking->status : $shipment->status;
        
        // ========== AMBIL KOORDINAT DARI DATABASE ==========
        $originCity = City::find($shipment->sender_city_id);
        $destCity = City::find($shipment->receiver_city_id);
        
        $originLat = $originCity->latitude ?? -6.5971;  // Bogor
        $originLng = $originCity->longitude ?? 106.8060;
        $originCityName = $originCity->name ?? 'Bogor';
        
        $destLat = $destCity->latitude ?? -6.2088;      // Jakarta
        $destLng = $destCity->longitude ?? 106.8456;
        $destCityName = $destCity->name ?? 'Jakarta';
        
        // ========== MARKER HANYA BERGERAK SAAT IN_TRANSIT KE ATAS ==========
        // Marker tetap di asal untuk pending dan picked_up
        if ($currentStatus == 'pending' || $currentStatus == 'picked_up') {
            $markerLat = $originLat;
            $markerLng = $originLng;
        } 
        // Marker di tengah perjalanan untuk in_transit
        elseif ($currentStatus == 'in_transit') {
            $markerLat = $originLat + ($destLat - $originLat) * 0.5;
            $markerLng = $originLng + ($destLng - $originLng) * 0.5;
        }
        // Marker di cabang tujuan untuk arrived_at_branch
        elseif ($currentStatus == 'arrived_at_branch') {
            $markerLat = $originLat + ($destLat - $originLat) * 0.75;
            $markerLng = $originLng + ($destLng - $originLng) * 0.75;
        }
        // Marker sangat dekat dengan tujuan untuk out_for_delivery
        elseif ($currentStatus == 'out_for_delivery') {
            $markerLat = $originLat + ($destLat - $originLat) * 0.95;
            $markerLng = $originLng + ($destLng - $originLng) * 0.95;
        }
        // Marker di tujuan untuk delivered
        elseif ($currentStatus == 'delivered') {
            $markerLat = $destLat;
            $markerLng = $destLng;
        }
        // Default marker di asal
        else {
            $markerLat = $originLat;
            $markerLng = $originLng;
        }
        
        // Tentukan icon marker berdasarkan status dan jarak
        $markerIcon = $this->getMarkerIcon($currentStatus, $originLat, $destLat);
        
        $trackings = [];
        foreach ($shipment->trackings as $track) {
            // ========== PERBAIKAN: PATH FOTO YANG BENAR ==========
            $photoUrl = null;
            if ($track->photo) {
                // Cek apakah photo sudah memiliki prefix storage/
                if (str_starts_with($track->photo, 'tracking_photos/')) {
                    $photoUrl = asset('storage/' . $track->photo);
                } elseif (str_starts_with($track->photo, 'storage/')) {
                    $photoUrl = asset($track->photo);
                } else {
                    $photoUrl = asset('storage/tracking_photos/' . basename($track->photo));
                }
            }
            
            $trackings[] = [
                'status' => $track->status,
                'status_text' => $this->getStatusText($track->status),
                'description' => $track->description ?? 'Tidak ada deskripsi',
                'location' => $track->location ?? '-',
                'tracked_at' => $track->tracked_at ? \Carbon\Carbon::parse($track->tracked_at)->format('d/m/Y H:i') : '-',
                'photo' => $photoUrl,  // <-- PAKAI YANG SUDAH DIPERBAIKI
            ];
        }
        
        return response()->json([
            'success' => true,
            'shipment' => [
                'id' => $shipment->id,
                'tracking_number' => $shipment->tracking_number,
                'total_weight' => $shipment->total_weight,
                'total_price' => (int) $shipment->total_price,
                'shipping_cost' => (int) ($shipment->shipping_cost ?? 0),
                'courier_fee' => (int) ($shipment->courier_fee ?? 0),
                'insurance_amount' => (int) ($shipment->insurance_amount ?? 0),
                'shipment_date' => $shipment->shipment_date ? \Carbon\Carbon::parse($shipment->shipment_date)->format('d/m/Y') : '-',
                'estimated_delivery_date' => $shipment->estimated_delivery_date ? \Carbon\Carbon::parse($shipment->estimated_delivery_date)->format('d/m/Y') : '-',
                'sender_name' => $shipment->sender_name ?? '-',
                'sender_phone' => $shipment->sender_phone ?? '-',
                'sender_address' => $shipment->sender_address ?? '-',
                'receiver_name' => $shipment->receiver_name ?? '-',
                'receiver_phone' => $shipment->receiver_phone ?? '-',
                'receiver_address' => $shipment->receiver_address ?? '-',
                'origin_city' => $originCityName,
                'destination_city' => $destCityName,
                'item_name' => $shipment->item_name ?? '-',
                'item_category' => $shipment->item_category ?? '-',
                'quantity' => $shipment->quantity ?? 1,
                'notes' => $shipment->notes,
                'photo' => $shipment->photo ? asset('storage/' . $shipment->photo) : null,
                'payment_method' => $shipment->payment_method ?? 'cash',
                'payment_code' => $shipment->payment_code,
                'paid_at' => $shipment->paid_at ? \Carbon\Carbon::parse($shipment->paid_at)->format('d/m/Y H:i') : '-',
                'service_type' => $shipment->service_type ?? 'Reguler',
                'origin_lat' => $originLat,
                'origin_lng' => $originLng,
                'destination_lat' => $destLat,
                'destination_lng' => $destLng,
                'marker_lat' => $markerLat,
                'marker_lng' => $markerLng,
                'marker_icon' => $markerIcon,
                'status' => $currentStatus,
                'status_text' => $this->getStatusText($currentStatus),
            ],
            'trackings' => $trackings,
        ]);
        
    } catch (\Exception $e) {
        \Log::error('getTrackingData error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

// Fungsi untuk menentukan icon marker
private function getMarkerIcon($status, $originLat, $destLat)
{
    // Hitung jarak antara asal dan tujuan
    $distance = abs($destLat - $originLat);
    
    // Jika status delivered, icon centang
    if ($status == 'delivered') {
        return 'fa-check-circle';
    }
    
    // Jika status out_for_delivery, pakai motor (antar ke rumah)
    if ($status == 'out_for_delivery') {
        return 'fa-motorcycle';
    }
    
    // Jika jarak jauh (lebih dari 5 derajat latitude) = antar pulau
    if ($distance > 5 && ($status == 'in_transit' || $status == 'arrived_at_branch')) {
        return 'fa-ship';
    }
    
    // Jika jarak dekat (kurang dari 1 derajat) = dalam kota
    if ($distance < 1) {
        return 'fa-motorcycle';
    }
    
    // Default pakai truck
    return 'fa-truck';
}

private function getStatusText($status)
{
    $statusMap = [
        'pending' => 'Menunggu Konfirmasi',
        'picked_up' => 'Paket Dijemput',
        'in_transit' => 'Dalam Perjalanan',
        'arrived_at_branch' => 'Tiba di Cabang',
        'out_for_delivery' => 'Sedang Dikirim',
        'delivered' => 'Pesanan Selesai',
        'cancelled' => 'Dibatalkan',
        'cancellation_requested' => 'Pengajuan Pembatalan'
    ];
    return $statusMap[$status] ?? $status;
}

private function getLatLngFromAddress($address)
{
    // Default koordinat Jakarta
    $default = ['lat' => -6.2088, 'lng' => 106.8456];
    if (!$address) return $default;
    return $default; // Sementara return default dulu untuk menghindari error
}

public function trackByNumber($trackingNumber)
{
    try {
        $customerId = Auth::guard('customer')->id();
        
        Log::info('trackByNumber called', ['tracking_number' => $trackingNumber, 'customer_id' => $customerId]);
        
        // Cari shipment berdasarkan tracking_number
        $shipment = Shipment::with(['trackings' => function($q) {
            $q->orderBy('tracked_at', 'desc'); // DESC untuk yang terbaru di atas
        }, 'sender', 'receiver', 'originBranch', 'destinationBranch'])
        ->where('tracking_number', $trackingNumber)
        ->where(function($q) use ($customerId) {
            $q->where('sender_id', $customerId)
              ->orWhere('receiver_id', $customerId);
        })
        ->first();
        
        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor resi tidak ditemukan atau bukan milik Anda'
            ]);
        }
        
        // Ambil tracking terbaru
        $latestTracking = $shipment->trackings->first();
        $currentStatus = $latestTracking ? $latestTracking->status : $shipment->status;
        
        // Format tracking data
        $trackings = [];
        foreach ($shipment->trackings as $track) {
            $trackings[] = [
                'status' => $track->status,
                'status_text' => $this->getStatusText($track->status),
                'description' => $track->description ?? 'Tidak ada deskripsi',
                'location' => $track->location ?? '-',
                'tracked_at' => $track->tracked_at ? \Carbon\Carbon::parse($track->tracked_at)->format('d/m/Y H:i') : '-',
                'photo' => $track->photo ? asset('storage/' . $track->photo) : null,
            ];
        }
        
        return response()->json([
            'success' => true,
            'shipment' => [
                'id' => $shipment->id,
                'tracking_number' => $shipment->tracking_number,
                'total_weight' => (float) $shipment->total_weight,
                'total_price' => (int) $shipment->total_price,
                'shipment_date' => $shipment->shipment_date ? \Carbon\Carbon::parse($shipment->shipment_date)->format('d/m/Y') : '-',
                'estimated_delivery_date' => $shipment->estimated_delivery_date ? \Carbon\Carbon::parse($shipment->estimated_delivery_date)->format('d/m/Y') : '-',
                'sender_name' => $shipment->sender->name ?? $shipment->sender_name ?? '-',
                'sender_phone' => $shipment->sender->phone ?? $shipment->sender_phone ?? '-',
                'sender_address' => $shipment->sender->address ?? $shipment->sender_address ?? '-',
                'receiver_name' => $shipment->receiver->name ?? $shipment->receiver_name ?? '-',
                'receiver_phone' => $shipment->receiver->phone ?? $shipment->receiver_phone ?? '-',
                'receiver_address' => $shipment->receiver->address ?? $shipment->receiver_address ?? '-',
                'origin_city' => $shipment->originBranch->city ?? '-',
                'destination_city' => $shipment->destinationBranch->city ?? '-',
                'item_name' => $shipment->item_name ?? '-',
                'item_category' => $shipment->item_category ?? '-',
                'quantity' => $shipment->quantity ?? 1,
                'status' => $currentStatus, // Gunakan status dari tracking terbaru
                'status_text' => $this->getStatusText($currentStatus),
            ],
            'trackings' => $trackings,
        ]);
        
    } catch (\Exception $e) {
        Log::error('trackByNumber error: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

public function shipmentDetail($id)
{
    $customer = Auth::guard('customer')->user();
    $customerId = $customer->id;
    
    $shipment = Shipment::with(['items', 'trackings', 'originBranch', 'destinationBranch', 'sender', 'receiver'])
                        ->where('id', $id)
                        ->where(function($q) use ($customerId) {
                            $q->where('sender_id', $customerId)
                              ->orWhere('receiver_id', $customerId);
                        })
                        ->firstOrFail();
    
    // Ambil nama kota dari database
    $originCity = City::find($shipment->sender_city_id);
    $destinationCity = City::find($shipment->receiver_city_id);
    
    $shipment->origin_city_name = $originCity->name ?? '-';
    $shipment->destination_city_name = $destinationCity->name ?? '-';
    
    $latestTracking = $shipment->trackings()->orderBy('tracked_at', 'desc')->first();
    if ($latestTracking) {
        $shipment->status = $latestTracking->status;
        $shipment->status_text = $this->getStatusText($latestTracking->status);
    } else {
        $shipment->status_text = $this->getStatusText($shipment->status);
    }
    
    if ($shipment->payment_status == 'unpaid' && !$shipment->payment_expired_at) {
        $shipment->payment_expired_at = $shipment->created_at->addHours(2);
        $shipment->save();
    }
    
    return view('customer.shipment-detail', compact('shipment', 'customer'));
}

public function allShipments()
{
    if (!Auth::guard('customer')->check()) {
        return redirect()->route('customer.login')->with('error', 'Silakan login terlebih dahulu');
    }
    
    $customer = Auth::guard('customer')->user();
    $customerId = $customer->id;
    
    // SEMUA PENGIRIMAN (tidak ada filter status atau payment)
    $shipments = Shipment::with(['originBranch', 'destinationBranch', 'trackings' => function($q) {
                            $q->orderBy('tracked_at', 'desc');
                        }])
                        ->where(function($q) use ($customerId) {
                            $q->where('sender_id', $customerId)
                              ->orWhere('receiver_id', $customerId);
                        })
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
    
    $title = 'Semua Pengiriman';
    $subtitle = 'Riwayat lengkap pengiriman Anda';
    
    return view('customer.shipments-list', compact('shipments', 'customer', 'title', 'subtitle'));
}

public function activeShipments()
{
    $customer = Auth::guard('customer')->user();
    $customerId = $customer->id;
    
    // Status yang termasuk "SEDANG PROSES" (BELUM SELESAI)
    $ongoingStatuses = ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery'];
    
    // Ambil SEMUA shipment yang sudah PAID
    $allShipments = Shipment::with(['originBranch', 'destinationBranch', 'trackings' => function($q) {
                            $q->orderBy('tracked_at', 'desc');
                        }])
                        ->where(function($q) use ($customerId) {
                            $q->where('sender_id', $customerId)
                              ->orWhere('receiver_id', $customerId);
                        })
                        ->where('payment_status', 'paid')
                        ->orderBy('created_at', 'desc')
                        ->get();
    
    // Filter: HANYA status yang termasuk ongoing (picked_up, in_transit, arrived_at_branch, out_for_delivery)
    $activeShipments = $allShipments->filter(function($shipment) use ($ongoingStatuses) {
        $latestTracking = $shipment->trackings->first();
        $status = $latestTracking ? $latestTracking->status : $shipment->status;
        
        // HANYA status yang ada di array ongoingStatuses
        return in_array($status, $ongoingStatuses);
    });
    
    // Pagination manual
    $perPage = 10;
    $currentPage = request()->get('page', 1);
    $currentItems = $activeShipments->slice(($currentPage - 1) * $perPage, $perPage);
    $shipments = new \Illuminate\Pagination\LengthAwarePaginator(
        $currentItems, 
        $activeShipments->count(), 
        $perPage, 
        $currentPage, 
        ['path' => request()->url()]
    );
    
    $title = 'Pengiriman Dalam Proses';
    $subtitle = 'Pengiriman yang sedang berjalan (dijemput, transit, dikirim)';
    
    return view('customer.shipments-list', compact('shipments', 'customer', 'title', 'subtitle'));
}

public function expensesShipments()
{
    $customer = Auth::guard('customer')->user();
    $customerId = $customer->id;
    
    // Ambil SEMUA shipment
    $shipments = Shipment::with(['originBranch', 'destinationBranch', 'trackings'])
                        ->where(function($q) use ($customerId) {
                            $q->where('sender_id', $customerId)
                              ->orWhere('receiver_id', $customerId);
                        })
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
    
    // HITUNG TOTAL EXPENSE - TANPA FILTER DULU UNTUK DEBUG
    $totalAll = Shipment::where(function($q) use ($customerId) {
                              $q->where('sender_id', $customerId)
                                ->orWhere('receiver_id', $customerId);
                          })
                          ->sum('total_price');
    
    // HITUNG TOTAL EXPENSE UNTUK STATUS YANG SUDAH DIPROSES
    $totalExpense = Shipment::where(function($q) use ($customerId) {
                              $q->where('sender_id', $customerId)
                                ->orWhere('receiver_id', $customerId);
                          })
                          ->whereNotIn('status', ['pending', 'cancelled'])
                          ->sum('total_price');
    
    // DEBUG - Log ke file
    \Log::info('Expenses calculation:', [
        'customer_id' => $customerId,
        'total_all' => $totalAll,
        'total_expense' => $totalExpense,
        'statuses_excluded' => ['pending', 'cancelled']
    ]);
    
    // TAMBAHKAN INFORMASI DEBUG KE VIEW (HAPUS NANTI)
    $debugInfo = [
        'total_all' => $totalAll,
        'total_expense' => $totalExpense,
        'shipments_count' => $shipments->total()
    ];
    
    $title = 'Riwayat Pengeluaran';
    $subtitle = 'Daftar semua pengiriman yang sudah diproses (selain menunggu dan dibatalkan)';
    
    return view('customer.expenses-list', compact('shipments', 'customer', 'title', 'subtitle', 'totalExpense', 'debugInfo'));
}
    

public function getNotifications()
{
    $customerId = Auth::guard('customer')->id();
    
    $notifications = Notification::where('customer_id', $customerId)
        ->orderBy('created_at', 'desc')
        ->limit(20)
        ->get();
    
    $unreadCount = Notification::where('customer_id', $customerId)
        ->where('is_read', false)
        ->count();
    
    return response()->json([
        'success' => true,
        'notifications' => $notifications,
        'unread_count' => $unreadCount
    ]);
}

    public function markNotificationRead(Request $request)
    {
        $notification = \App\Models\Notification::find($request->id);
        if ($notification) {
            $notification->is_read = true;
            $notification->save();
        }
        return response()->json(['success' => true]);
    }

    public function clearNotifications()
    {
        $customerId = Auth::guard('customer')->id();
        \App\Models\Notification::where('customer_id', $customerId)->delete();
        return response()->json(['success' => true]);
    }

    public function orderSuccess($id)
    {
        $customer = Auth::guard('customer')->user();
        $shipment = Shipment::with(['sender', 'receiver', 'originBranch', 'destinationBranch', 'items'])
                            ->findOrFail($id);
        
        return view('customer.order-success', compact('shipment', 'customer'));
    }

    // =====================================================
    // API UNTUK RATES & SHIPPING COST
    // =====================================================
    public function getCourierFee(Request $request)
    {
        $branchId = $request->branch_id;
        $districtId = $request->district_id;
        
        $courierRate = CourierRate::where('branch_id', $branchId)
                                  ->where('district_id', $districtId)
                                  ->first();
        
        $fee = $courierRate ? $courierRate->price : 15000;
        
        return response()->json([
            'success' => true,
            'fee' => $fee
        ]);
    }

    public function getShippingCost(Request $request)
    {
        $originCity = $request->origin_city;
        $destinationCity = $request->destination_city;
        $weight = $request->weight;
        $serviceType = $request->service_type ?? 'reguler';

            // TAMBAHKAN LOG UNTUK DEBUG
    Log::info('getShippingCost called', [
        'origin' => $originCity,
        'destination' => $destinationCity,
        'weight' => $weight
    ]);
    
    $rate = Rate::where('origin_city', $originCity)
                ->where('destination_city', $destinationCity)
                ->where('service_type', $serviceType)
                ->where('is_active', true)
                ->first();
    
    // TAMBAHKAN LOG HASIL QUERY
    Log::info('Rate found: ' . ($rate ? 'Yes' : 'No'));
        
        $rate = Rate::where('origin_city', $originCity)
                    ->where('destination_city', $destinationCity)
                    ->where('service_type', $serviceType)
                    ->where('is_active', true)
                    ->first();
        
        if (!$rate) {
            return response()->json([
                'success' => false,
                'message' => 'Tarif tidak ditemukan untuk rute ' . $originCity . ' ke ' . $destinationCity
            ]);
        }
        
        $totalPrice = $rate->price_per_kg * $weight;
        
        return response()->json([
            'success' => true,
            'price' => $totalPrice,
            'price_per_kg' => $rate->price_per_kg,
            'estimated_days' => $rate->estimated_days,
            'service_type' => $rate->service_type
        ]);
    }

    public function getCitiesByProvince($provinceId)
    {
        $cities = City::where('province_id', $provinceId)
                      ->orderBy('name')
                      ->get(['id', 'name']);
        
        return response()->json($cities);
    }

    public function getDistrictsByCity($cityId)
    {
        $districts = District::where('city_id', $cityId)
                             ->orderBy('name')
                             ->get(['id', 'name']);
        
        return response()->json($districts);
    }

    public function getAddressBook()
    {
        try {
            $customerId = Auth::guard('customer')->id();
            $addresses = AddressBook::where('customer_id', $customerId)
                                    ->orderBy('is_default', 'desc')
                                    ->orderBy('created_at', 'desc')
                                    ->get();
            
            return response()->json($addresses);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }

    public function saveAddressBook(Request $request)
    {
        try {
            $customerId = Auth::guard('customer')->id();
            
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'phone' => 'required|string|max:15',
                'address' => 'required|string',
                'city' => 'required|string',
                'type' => 'required|in:sender,receiver',
                'province_id' => 'nullable|integer',
                'city_id' => 'nullable|integer',
                'district_id' => 'nullable|integer',
            ]);
            
            $address = AddressBook::create([
                'customer_id' => $customerId,
                'name' => $request->name,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'province_id' => $request->province_id,
                'city_id' => $request->city_id,
                'district_id' => $request->district_id,
                'type' => $request->type,
                'is_default' => false,
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Alamat berhasil disimpan',
                'address' => $address
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan alamat: ' . $e->getMessage()
            ], 500);
        }
    }

public function hitungTarif(Request $request)
{
    $originCity = $request->origin_city;
    $destinationCity = $request->destination_city;
    $weight = $request->weight;
    
    // NORMALISASI UNTUK JAKARTA
    if ($destinationCity == 'Jakarta Selatan') {
        $destinationCity = 'Kota Jakarta Selatan';
    }
    
    Log::info('hitungTarif called (normalized)', [
        'origin' => $originCity,
        'destination' => $destinationCity,
        'weight' => $weight
    ]);
    
    $rates = Rate::where('origin_city', $originCity)
                ->where('destination_city', $destinationCity)
                ->where('is_active', 1)
                ->get();
    
    Log::info('Rates found: ' . $rates->count());
    
    if ($rates->count() > 0) {
        $results = [];
        foreach ($rates as $rate) {
            $results[] = [
                'service_type' => $rate->service_type,
                'price_per_kg' => (float) $rate->price_per_kg,
                'price' => (float) $rate->price_per_kg * $weight,
                'days' => $rate->estimated_days
            ];
        }
        
        return response()->json([
            'success' => true,
            'rates' => $results
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => "Tidak ada tarif untuk rute {$originCity} ke {$destinationCity}"
    ]);
}

    private function generatePaymentCode()
{
    $prefix = 'GOPAY';
    $random = strtoupper(substr(uniqid(), -6));
    $code = $prefix . $random;
    
    while (Shipment::where('payment_code', $code)->exists()) {
        $random = strtoupper(substr(uniqid(), -6));
        $code = $prefix . $random;
    }
    
    return $code;
}

// Generate QR Code untuk GoPay
private function generateGoPayQR($amount, $paymentCode)
{
    // Buat string sederhana untuk QR code (hindari array)
    $qrString = "PAYMENT:{$paymentCode}|AMOUNT:{$amount}|MERCHANT:EkspedisiOnline|EXPIRY:" . now()->addHours(2)->timestamp;
    
    return 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qrString);
}

// Cek status pembayaran (untuk polling)
public function checkPaymentStatus(Request $request)
{
    $paymentCode = $request->payment_code;
    
    $shipment = Shipment::where('payment_code', $paymentCode)->first();
    
    if (!$shipment) {
        return response()->json(['success' => false, 'message' => 'Kode pembayaran tidak ditemukan']);
    }
    
    // Cek apakah sudah kadaluarsa
    if (now()->gt($shipment->payment_expired_at)) {
        return response()->json([
            'success' => false, 
            'status' => 'expired',
            'message' => 'Kode pembayaran telah kadaluarsa'
        ]);
    }
    
    // Simulasi pengecekan pembayaran ke GoPay API
    // Di sini Anda bisa integrasi dengan GoPay API sesungguhnya
    
    // Untuk demo, kita akan cek manual via input user
    return response()->json([
        'success' => true,
        'payment_status' => $shipment->payment_status,
        'status' => $shipment->payment_status,
        'amount' => $shipment->total_price
    ]);
}

// Proses pembayaran manual (input kode)
public function processPaymentCode(Request $request)
{
    $request->validate([
        'payment_code' => 'required|string',
        'amount' => 'required|numeric'
    ]);
    
    $shipment = Shipment::where('payment_code', $request->payment_code)
                        ->where('payment_status', 'unpaid')
                        ->first();
    
    if (!$shipment) {
        return response()->json([
            'success' => false, 
            'message' => 'Kode pembayaran tidak valid'
        ]);
    }
    
    // Cek apakah sudah kadaluarsa
    if (now()->gt($shipment->payment_expired_at)) {
        $shipment->payment_status = 'expired';
        $shipment->save();
        
        return response()->json([
            'success' => false, 
            'message' => 'Kode pembayaran telah kadaluarsa',
            'status' => 'expired'
        ]);
    }
    
    // Cek apakah nominal sesuai
    if ($request->amount != $shipment->total_price) {
        return response()->json([
            'success' => false, 
            'message' => 'Nominal pembayaran tidak sesuai. Harusnya: Rp ' . number_format($shipment->total_price, 0, ',', '.')
        ]);
    }
    
    // Update status pembayaran
    $shipment->payment_status = 'paid';
    $shipment->paid_at = now();
    $shipment->save();
    
    // Buat tracking pertama
    Tracking::create([
        'shipment_id' => $shipment->id,
        'status' => 'pending',
        'description' => 'Pembayaran telah diterima, pesanan sedang diproses',
        'location' => 'GoPay',
        'tracked_at' => now()
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Pembayaran berhasil! Pesanan Anda akan segera diproses.',
        'tracking_number' => $shipment->tracking_number
    ]);
}

public function getBranchesByCity($cityId)
{
    // Cari kota berdasarkan ID
    $city = City::find($cityId);
    
    if (!$city) {
        return response()->json([]);
    }
    
    // Cari branch berdasarkan nama kota (karena city_id di branches mungkin NULL)
    $branches = Branch::where('city', 'LIKE', '%' . $city->name . '%')
                      ->where('is_active', true)
                      ->get(['id', 'name', 'address', 'city']);
    
    // Jika tidak ada, coba cari berdasarkan city_id
    if ($branches->isEmpty()) {
        $branches = Branch::where('city_id', $cityId)
                          ->where('is_active', true)
                          ->get(['id', 'name', 'address', 'city']);
    }
    
    return response()->json($branches);
}

// DashboardController.php
public function getBranchesByCityName(Request $request)
{
    $cityName = $request->city_name;
    
    Log::info('getBranchesByCityName called', ['city_name' => $cityName]);
    
    // Cari branch berdasarkan nama kota (LIKE)
    $branches = Branch::where('city', 'LIKE', '%' . $cityName . '%')
                      ->orWhere('name', 'LIKE', '%' . $cityName . '%')
                      ->where('is_active', true)
                      ->get(['id', 'name', 'address', 'city']);
    
    // Jika tidak ada, coba cari berdasarkan city_id dari tabel cities
    if ($branches->isEmpty()) {
        // Cari city berdasarkan nama
        $city = City::where('name', 'LIKE', '%' . $cityName . '%')->first();
        if ($city) {
            $branches = Branch::where('city_id', $city->id)
                              ->where('is_active', true)
                              ->get(['id', 'name', 'address', 'city']);
        }
    }
    
    Log::info('Branches found: ' . $branches->count());
    
    return response()->json($branches);
}

public function confirmMidtransPayment(Request $request)
{
    $shipment = Shipment::where('tracking_number', $request->tracking_number)->first();
    
    if (!$shipment) {
        return response()->json(['success' => false, 'message' => 'Shipment not found']);
    }
    
    // Verifikasi ke Midtrans (opsional)
    Config::$serverKey = config('midtrans.server_key');
    Config::$isProduction = false;
    
    try {
        $status = Transaction::status($shipment->midtrans_order_id);
        
        if ($status->transaction_status == 'settlement' || $status->transaction_status == 'capture') {
            $shipment->payment_status = 'paid';
            $shipment->paid_at = now();
            $shipment->midtrans_transaction_id = $status->transaction_id;
            $shipment->save();
            
            // Buat tracking
            Tracking::create([
                'shipment_id' => $shipment->id,
                'status' => 'pending',
                'description' => 'Pembayaran telah diterima, pesanan sedang diproses',
                'location' => 'Midtrans',
                'tracked_at' => now()
            ]);
            
            return response()->json(['success' => true, 'message' => 'Payment confirmed']);
        }
        
        return response()->json(['success' => false, 'message' => 'Payment not settled yet']);
        
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}

public function confirmPaymentWithProof(Request $request)
{
    try {
        $request->validate([
            'payment_code' => 'required',
            'payment_proof' => 'required|image|max:2048'
        ]);
        
        $shipment = Shipment::where('payment_code', $request->payment_code)
                            ->where('payment_status', 'unpaid')
                            ->first();
        
        if (!$shipment) {
            return response()->json([
                'success' => false, 
                'message' => 'Pesanan tidak ditemukan atau sudah dibayar'
            ]);
        }
        
        // Upload bukti
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = time() . '_' . $shipment->tracking_number . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment_proofs', $filename, 'public');
            $shipment->payment_proof = $path;
        }
        
        // Update status
        $shipment->payment_status = 'paid';
        $shipment->paid_at = now();
        $shipment->save();
        
        // Buat tracking
        \DB::table('shipment_trackings')->insert([
            'shipment_id' => $shipment->id,
            'status' => 'pending',
            'description' => 'Pembayaran telah dikonfirmasi, pesanan sedang diproses',
            'location' => 'System',
            'tracked_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        // ========== KIRIM NOTIFIKASI KE CUSTOMER ==========
        try {
            $customerId = $shipment->sender_id;
            
            \App\Models\Notification::create([
                'customer_id' => $customerId,
                'title' => '✅ Pembayaran Berhasil Diverifikasi',
                'message' => "Pembayaran untuk resi {$shipment->tracking_number} telah berhasil diverifikasi. Pesanan Anda akan segera diproses.",
                'type' => 'payment',
                'is_read' => false,
                'link' => "/customer/shipment-detail/{$shipment->id}",
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            \Log::info('Notifikasi pembayaran berhasil dibuat untuk customer_id: ' . $customerId);
            
        } catch (\Exception $e) {
            \Log::error('Gagal membuat notifikasi payment: ' . $e->getMessage());
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikonfirmasi! Pesanan akan segera diproses.'
        ]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal: ' . json_encode($e->errors())
        ], 422);
    } catch (\Exception $e) {
        \Log::error('Confirm payment error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

// DashboardController.php - tambahkan method ini

public function requestCancel(Request $request)
{
    $request->validate([
        'shipment_id' => 'required|exists:shipments,id',
        'reason' => 'required|string|max:255',
        'description' => 'nullable|string'
    ]);

    $shipment = Shipment::findOrFail($request->shipment_id);
    $customerId = Auth::guard('customer')->id();

    // Validasi: hanya pemilik shipment yang bisa request cancel
    if ($shipment->sender_id != $customerId && $shipment->receiver_id != $customerId) {
        return response()->json([
            'success' => false,
            'message' => 'Anda tidak memiliki akses untuk membatalkan pesanan ini'
        ], 403);
    }

    // Validasi: hanya status pending yang bisa dibatalkan
    if ($shipment->status != 'pending') {
        return response()->json([
            'success' => false,
            'message' => 'Pesanan hanya bisa dibatalkan saat status masih "Menunggu"'
        ], 400);
    }

    // Cek apakah sudah pernah request cancel
    $existingRequest = CancelRequest::where('shipment_id', $shipment->id)
        ->whereIn('status', ['pending', 'approved'])
        ->first();

    if ($existingRequest) {
        return response()->json([
            'success' => false,
            'message' => 'Anda sudah pernah mengajukan pembatalan untuk pesanan ini'
        ], 400);
    }

    // Buat cancel request
    $cancelRequest = CancelRequest::create([
        'shipment_id' => $shipment->id,
        'customer_id' => $customerId,
        'reason' => $request->reason,
        'description' => $request->description,
        'status' => 'pending',
        'requested_at' => now()
    ]);

    // Update status shipment menjadi cancel_request (lebih pendek)
    $shipment->status = 'cancel_request';
    $shipment->save();

    // Buat tracking
    Tracking::create([
        'shipment_id' => $shipment->id,
        'status' => 'cancel_request',
        'description' => 'Pengajuan pembatalan pesanan telah diajukan, menunggu konfirmasi admin',
        'location' => 'System',
        'tracked_at' => now()
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Pengajuan pembatalan berhasil dikirim. Admin akan memproses dalam waktu 1x24 jam.'
    ]);
}

// Approve cancel (untuk admin)
public function approveCancel(Request $request)
{
    $request->validate([
        'cancel_request_id' => 'required|exists:cancel_requests,id'
    ]);

    $cancelRequest = CancelRequest::with('shipment')->findOrFail($request->cancel_request_id);

    if ($cancelRequest->status != 'pending') {
        return response()->json([
            'success' => false,
            'message' => 'Request sudah diproses sebelumnya'
        ]);
    }

    $cancelRequest->status = 'approved';
    $cancelRequest->processed_at = now();
    $cancelRequest->save();

    // Update shipment status
    $shipment = $cancelRequest->shipment;
    $shipment->status = 'cancelled';
    $shipment->save();

try {
    Notification::create([
        'customer_id' => $shipment->sender_id,
        'title' => '❌ Pembatalan Disetujui',
        'message' => "Pengajuan pembatalan untuk resi {$shipment->tracking_number} telah disetujui.",
        'type' => 'cancellation',
        'is_read' => false,
        'link' => "/customer/shipment-detail/{$shipment->id}",
        'created_at' => now(),
        'updated_at' => now()
    ]);
} catch (\Exception $e) {
    \Log::error('Failed to create cancellation notification: ' . $e->getMessage());
}

    // Buat tracking
    Tracking::create([
        'shipment_id' => $shipment->id,
        'status' => 'cancelled',
        'description' => 'Pesanan telah dibatalkan. Alasan: ' . $cancelRequest->reason,
        'location' => 'System',
        'tracked_at' => now()
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Pembatalan pesanan telah disetujui'
    ]);
}

// Update password
public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
    ]);
    
    $customer = Auth::guard('customer')->user();
    
    if (!Hash::check($request->current_password, $customer->password)) {
        return back()->with('error', 'Password lama tidak sesuai');
    }
    
    $customer->password = Hash::make($request->new_password);
    $customer->save();
    
    return back()->with('success', 'Password berhasil diubah');
}

// Get profile statistics
// Get profile statistics for AJAX
public function getProfileStatistics()
{
    try {
        $customerId = Auth::guard('customer')->id();
        
        // Total semua pengiriman (apa pun statusnya)
        $totalShipments = Shipment::where(function($q) use ($customerId) {
            $q->where('sender_id', $customerId)
              ->orWhere('receiver_id', $customerId);
        })->count();
        
        // Pengiriman selesai (delivered)
        $completedShipments = Shipment::where(function($q) use ($customerId) {
            $q->where('sender_id', $customerId)
              ->orWhere('receiver_id', $customerId);
        })->where('status', 'delivered')->count();
        
        // Pengiriman dalam proses (picked_up, in_transit, arrived_at_branch, out_for_delivery) 
        // dan sudah dibayar
        $ongoingShipments = Shipment::where(function($q) use ($customerId) {
            $q->where('sender_id', $customerId)
              ->orWhere('receiver_id', $customerId);
        })
        ->whereIn('status', ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery'])
        ->where('payment_status', 'paid')
        ->count();
        
        // Total belanja (hanya yang sudah lunas/dibayar)
        $totalSpent = Shipment::where(function($q) use ($customerId) {
            $q->where('sender_id', $customerId)
              ->orWhere('receiver_id', $customerId);
        })
        ->where('payment_status', 'paid')
        ->sum('total_price');
        
        return response()->json([
            'success' => true,
            'total_shipments' => $totalShipments,
            'completed_shipments' => $completedShipments,
            'ongoing_shipments' => $ongoingShipments,
            'total_spent' => (float) $totalSpent
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Profile statistics error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'total_shipments' => 0,
            'completed_shipments' => 0,
            'ongoing_shipments' => 0,
            'total_spent' => 0
        ]);
    }
}

// Method untuk halaman cek tarif
public function cekTarif()
{
    $customer = Auth::guard('customer')->user();
    
    // Ambil semua kota unik dari tabel rates (origin_city)
    $cities = Rate::select('origin_city')
        ->where('is_active', true)
        ->whereNotNull('origin_city')
        ->where('origin_city', '!=', '')
        ->groupBy('origin_city')
        ->orderBy('origin_city')
        ->pluck('origin_city');
    
    // Tambahkan juga kota dari destination_city
    $destCities = Rate::select('destination_city')
        ->where('is_active', true)
        ->whereNotNull('destination_city')
        ->where('destination_city', '!=', '')
        ->groupBy('destination_city')
        ->orderBy('destination_city')
        ->pluck('destination_city');
    
    // Gabungkan dan unique
    $allCities = $cities->merge($destCities)->unique()->sort()->values();
    
    return view('customer.cek-tarif', compact('customer', 'allCities'));
}

public function dropPoints()
{
    $customer = Auth::guard('customer')->user();
    return view('customer.drop-points', compact('customer'));
}

public function faq()
{
    $customer = Auth::guard('customer')->user();
    
    // Ambil semua FAQ yang aktif, urutkan berdasarkan sort_order
    $faqs = Faq::active()
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
    
    // Kelompokkan berdasarkan kategori
    $faqsByCategory = [
        'pengiriman' => $faqs->where('category', 'pengiriman'),
        'pembayaran' => $faqs->where('category', 'pembayaran'),
        'tracking' => $faqs->where('category', 'tracking'),
        'akun' => $faqs->where('category', 'akun'),
    ];
    
    return view('customer.faq', compact('customer', 'faqs', 'faqsByCategory'));
}

// Di DashboardController.php, tambahkan method untuk update tracking
public function updateTracking(Request $request)
{
    $request->validate([
        'shipment_id' => 'required|exists:shipments,id',
        'status' => 'required|string',
        'description' => 'nullable|string',
        'location' => 'nullable|string'
    ]);

    $shipment = Shipment::findOrFail($request->shipment_id);
    
    // Buat tracking baru
    \DB::table('shipment_trackings')->insert([
        'shipment_id' => $shipment->id,
        'status' => $request->status,
        'description' => $request->description ?? '',
        'location' => $request->location ?? 'System',
        'tracked_at' => now(),
        'created_at' => now(),
        'updated_at' => now()
    ]);

    // Update status shipment
    $shipment->status = $request->status;
    if ($request->status == 'delivered') {
        $shipment->actual_delivery_date = now();
    }
    $shipment->save();

    $statusText = [
        'pending' => 'Menunggu Konfirmasi',
        'picked_up' => 'Paket Dijemput',
        'in_transit' => 'Dalam Perjalanan',
        'arrived_at_branch' => 'Tiba di Cabang',
        'out_for_delivery' => 'Sedang Dikirim',
        'delivered' => 'Pesanan Selesai',
        'cancelled' => 'Dibatalkan'
    ];

    $statusName = $statusText[$request->status] ?? $request->status;

    // Kirim notifikasi
try {
    Notification::create([
        'customer_id' => $shipment->sender_id,
        'title' => '🚚 Status Pengiriman Diperbarui',
        'message' => "Resi {$shipment->tracking_number} - Status: {$statusName}",
        'type' => 'shipment',
        'is_read' => false,
        'link' => "/customer/shipment-detail/{$shipment->id}",
        'created_at' => now(),
        'updated_at' => now()
    ]);
} catch (\Exception $e) {
    \Log::error('Failed to create tracking notification: ' . $e->getMessage());
}

    return response()->json([
        'success' => true,
        'message' => 'Status berhasil diupdate'
    ]);
}

}