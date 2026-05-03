<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Rate;
use App\Models\Branch;
use App\Models\Shipment;
use App\Models\Customer;
use App\Models\Province;
use App\Models\City;
use App\Models\District;
use App\Models\Carousel; 
use App\Models\CourierRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ShipmentTracking;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('customer.dashboard');
        }
        
        // TAMBAHKAN DATA CAROUSEL
        $carousels = Carousel::where('is_active', true)->orderBy('sort_order')->get();
        
        // Jika tidak ada carousel, buat default
        if ($carousels->isEmpty()) {
            $carousels = collect([
                (object)[
                    'title' => 'Kirim Barang Mudah & Cepat',
                    'subtitle' => 'Layanan pengiriman terpercaya',
                    'description' => 'Tracking real-time, harga terjangkau, dan customer service 24/7',
                    'button_text' => 'Kirim Sekarang',
                    'button_link' => route('customer.login'),
                    'bg_color' => '#e60012',
                    'image' => null
                ]
            ]);
        }
        
        $cities = City::with('province')->get();
        $branches = Branch::where('is_active', true)->get();
        $rates = Rate::where('is_active', true)->get();
        $provinces = Province::all();
        
        $totalShipments = Shipment::count();
        $totalCustomers = Customer::count();
        $totalBranches = Branch::count();
        
        // TAMBAHKAN JUGA TOTAL ACTIVE, UNPAID, SPENT UNTUK STATISTIK
        $activeShipments = Shipment::whereNotIn('status', ['delivered', 'cancelled'])->count();
        $unpaidShipments = Shipment::where('payment_status', 'unpaid')->count();
        $totalSpent = Shipment::where('payment_status', 'paid')->sum('total_price');
        
        return view('home', compact(
            'carousels',      // TAMBAHKAN INI
            'cities', 
            'branches', 
            'rates', 
            'totalShipments', 
            'totalCustomers', 
            'totalBranches', 
            'provinces',
            'activeShipments',
            'unpaidShipments',
            'totalSpent'
        ));
    }

    // Ambil kota berdasarkan provinsi (AJAX)
    public function getCitiesByProvince($provinceId)
    {
        $cities = City::where('province_id', $provinceId)->get();
        return response()->json($cities);
    }

    // Ambil kecamatan berdasarkan kota (AJAX)
    public function getDistrictsByCity($cityId)
    {
        $districts = District::where('city_id', $cityId)->get();
        return response()->json($districts);
    }

    // Ambil biaya kurir berdasarkan cabang tujuan dan kecamatan (AJAX)
    public function getCourierFee(Request $request)
    {
        $branchId = $request->branch_id;
        $districtId = $request->district_id;
        
        $courierRate = CourierRate::where('branch_id', $branchId)
                                  ->where('district_id', $districtId)
                                  ->first();
        
        $fee = $courierRate ? $courierRate->price : 15000;
        $days = $courierRate ? $courierRate->estimated_days : 1;
        
        return response()->json([
            'success' => true,
            'fee' => $fee,
            'estimated_days' => $days
        ]);
    }

    // Hitung ongkir antar cabang (AJAX)
    public function getShippingCost(Request $request)
    {
        $originCity = $request->origin_city;
        $destinationCity = $request->destination_city;
        $weight = $request->weight;
        $serviceType = $request->service_type ?? 'EZ';
        
        $rate = Rate::where('origin_city', $originCity)
                    ->where('destination_city', $destinationCity)
                    ->where('service_type', $serviceType)
                    ->where('is_active', true)
                    ->first();
        
        if (!$rate) {
            return response()->json([
                'success' => false,
                'message' => 'Tarif tidak ditemukan'
            ]);
        }
        
        $totalPrice = $rate->price_per_kg * $weight;
        
        return response()->json([
            'success' => true,
            'price' => $totalPrice,
            'price_per_kg' => $rate->price_per_kg,
            'estimated_days' => $rate->estimated_days
        ]);
    }

    public function cekTarif()
    {
        $provinces = Province::all();
        $cities = City::all();
        $rates = Rate::where('is_active', true)->get();
        
        return view('cek-tarif', compact('provinces', 'cities', 'rates'));
    }

    public function hitungTarif(Request $request)
    {
        $request->validate([
            'origin_city' => 'required|string',
            'destination_city' => 'required|string',
            'weight' => 'required|numeric|min:0.1',
        ]);

        $rates = Rate::where('origin_city', $request->origin_city)
                    ->where('destination_city', $request->destination_city)
                    ->where('is_active', true)
                    ->get();

        if ($rates->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tarif tidak ditemukan untuk rute tersebut'
            ]);
        }

        $results = [];
        foreach ($rates as $rate) {
            $results[] = [
                'service_type' => $rate->service_type,
                'price' => $rate->price_per_kg * $request->weight,
                'price_per_kg' => $rate->price_per_kg,
                'days' => $rate->estimated_days,
                'weight' => $request->weight
            ];
        }

        return response()->json([
            'success' => true,
            'rates' => $results
        ]);
    }

    public function track(Request $request)
    {
        return view('track');
    }

    public function dropPoints()
    {
        $branches = Branch::where('is_active', true)->get();
        return view('drop-points', compact('branches'));
    }

    public function vouchers()
    {
        return view('vouchers');
    }

    private function getProvinces()
    {
        return Province::all();
    }

public function tracking(Request $request)
{
    $resi = $request->query('resi');
    $shipment = null;
    $trackings = collect();
    
    if ($resi) {
        $shipment = Shipment::with(['originBranch', 'destinationBranch'])
            ->where('tracking_number', $resi)
            ->first();
        
        if ($shipment) {
            $trackings = ShipmentTracking::where('shipment_id', $shipment->id)
                ->orderBy('tracked_at', 'asc')
                ->get();
        }
    }
    
    return view('public.tracking', compact('shipment', 'trackings', 'resi'));
}

public function trackingApi(Request $request)
{
    $resi = $request->query('resi');
    
    if (!$resi) {
        return response()->json(['success' => false, 'message' => 'Nomor resi tidak ditemukan']);
    }
    
    $shipment = Shipment::with(['originBranch', 'destinationBranch'])
        ->where('tracking_number', $resi)
        ->first();
    
    if (!$shipment) {
        return response()->json(['success' => false, 'message' => 'Resi tidak ditemukan']);
    }
    
    $trackings = ShipmentTracking::where('shipment_id', $shipment->id)
        ->orderBy('tracked_at', 'asc')
        ->get();
    
    return response()->json([
        'success' => true,
        'shipment' => [
            'id' => $shipment->id,
            'tracking_number' => $shipment->tracking_number,
            'status' => $shipment->status,
            'sender_name' => $shipment->sender_name,
            'sender_phone' => $shipment->sender_phone,
            'receiver_name' => $shipment->receiver_name,
            'receiver_phone' => $shipment->receiver_phone,
            'origin_city' => $shipment->originBranch->city ?? '-',
            'destination_city' => $shipment->destinationBranch->city ?? '-',
            'total_weight' => $shipment->total_weight,
            'total_price' => $shipment->total_price,
            'shipment_date' => $shipment->shipment_date ? date('d/m/Y', strtotime($shipment->shipment_date)) : '-',
            'estimated_delivery_date' => $shipment->estimated_delivery_date ? date('d/m/Y', strtotime($shipment->estimated_delivery_date)) : '-',
        ],
        'trackings' => $trackings->map(function($track) {
            // Perbaiki path foto
            $photoUrl = null;
            if ($track->photo) {
                // Cek apakah sudah ada prefix storage
                if (strpos($track->photo, 'storage/') === 0 || strpos($track->photo, '/storage/') === 0) {
                    $photoUrl = asset($track->photo);
                } else {
                    $photoUrl = asset('storage/' . $track->photo);
                }
            }
            
            return [
                'status' => $track->status,
                'tracked_at' => $track->tracked_at ? date('d/m/Y H:i', strtotime($track->tracked_at)) : '-',
                'description' => $track->description,
                'location' => $track->location,
                'photo' => $photoUrl,
            ];
        })
    ]);
}
}