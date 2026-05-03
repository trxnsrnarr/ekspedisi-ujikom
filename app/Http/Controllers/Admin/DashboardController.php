<?php

namespace App\Http\Controllers\Admin;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ShipmentExport;
use App\Exports\RiwayatPengirimanExport;
use App\Exports\RiwayatPenjemputanExport;
use App\Exports\RiwayatPengirimanCashierExport;
use App\Exports\RiwayatPenerimaanCashierExport;
use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentTracking;
use App\Models\Customer;
use App\Models\User;
use App\Models\Branch;
use App\Models\Carousel;
use App\Models\AboutUs;
use App\Models\ContactInfo;
use App\Models\ContactMessage;
use App\Models\CancelRequest; 
use App\Models\Logo;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    // INDEX - Dashboard utama
    public function index()
    {
        $user = Auth::guard('admin')->user();
        $role = $user->role;
        
        $stats = [];
        $recentShipments = collect();
        $myPickups = collect();
        $myDeliveries = collect();
        $completedDeliveries = collect();
        $statusCounts = collect();
        
        if ($role == 'courier') {
            $courierId = $user->id;
            $branchId = $user->branch_id;
            
            // =============================================
            // PENJEMPUTAN SAYA (HAPUS ->count() di akhir)
            // =============================================
            $myPickups = Shipment::where('pickup_by_courier_id', $courierId)
                ->where('payment_status', 'paid')
                ->get()
                ->filter(function ($paket) {
                    $pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
                        ->where('status', 'picked_up')
                        ->count();
                    return $pickedUpCount < 3;
                });
            // $myPickups adalah Collection, bisa dipanggil ->count() nanti
            
            // =============================================
            // PENGIRIMAN SAYA
            // =============================================
            $myDeliveries = Shipment::where('courier_id', $courierId)
                ->where('payment_status', 'paid')
                ->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery', 'arrived_at_branch'])
                ->orderBy('assigned_at', 'desc')
                ->get();
            
            // =============================================
            // RIWAYAT SELESAI
            // =============================================
            $completedDeliveries = Shipment::where('status', 'delivered')
                ->where('payment_status', 'paid')
                ->where(function($q) use ($courierId) {
                    $q->where('courier_id', $courierId)
                    ->orWhere('pickup_by_courier_id', $courierId);
                })
                ->orderBy('actual_delivery_date', 'desc')
                ->limit(10)
                ->get();
            
            $stats = [
                'penjemputan_saya' => $myPickups->count(),  // <-- SEKARANG BISA karena $myPickups adalah Collection
                'pengiriman_saya' => $myDeliveries->count(),
            ];            
        } elseif (in_array($role, ['admin', 'manager'])) {
            $branchId = $user->branch_id;
            $stats = [
                'total_shipments' => Shipment::count(),
                'total_revenue' => Shipment::where('payment_status', 'paid')->sum('total_price'),
                'active_shipments' => Shipment::whereNotIn('status', ['delivered', 'cancelled'])->count(),
                'total_customers' => Customer::count(),
            ];
            
            // ========== PERBAIKAN: AMBIL 2 DATA TERBARU BERDASARKAN BRANCH ==========
            if ($role == 'manager' && $branchId) {
                // Untuk Manager: hanya tampilkan pengiriman dari cabangnya
                $recentShipments = Shipment::with(['originBranch', 'destinationBranch'])
                    ->where(function($q) use ($branchId) {
                        $q->where('origin_branch_id', $branchId)
                        ->orWhere('destination_branch_id', $branchId);
                    })
                    ->orderBy('created_at', 'desc')
                    ->limit(2)
                    ->get();
            } else {
                // Untuk Admin: tampilkan semua (tetap 2 terbaru)
                $recentShipments = Shipment::with(['originBranch', 'destinationBranch'])
                    ->orderBy('created_at', 'desc')
                    ->limit(2)  // HANYA 2 DATA TERBARU
                    ->get();
            }
            
            $statusCounts = Shipment::select('status', DB::raw('count(*) as total'))->groupBy('status')->get();
        } elseif ($role == 'cashier') {
            $branchId = $user->branch_id;
            
            $stats = [
                'pending_payments' => Shipment::where('payment_status', 'unpaid')->count(),
                'today_payments' => Shipment::whereDate('paid_at', today())->count(),
                'total_revenue_today' => Shipment::whereDate('paid_at', today())->where('payment_status', 'paid')->sum('total_price'),
            ];
            
            // Tampilkan 2 pengiriman terbaru yang terkait cabang kasir
            $recentShipments = Shipment::with(['originBranch', 'destinationBranch'])
                ->where(function($q) use ($branchId) {
                    $q->where('origin_branch_id', $branchId)
                    ->orWhere('destination_branch_id', $branchId);
                })
                ->orderBy('created_at', 'desc')
                ->limit(2)  // HANYA 2 DATA TERBARU
                ->get();
        }
        
        return view('admin.dashboard', compact(
            'role', 
            'stats', 
            'recentShipments',
            'myPickups',
            'myDeliveries',
            'completedDeliveries',
            'statusCounts'
        ));
    }
    
    // =============================================
    // DETAIL PAKET + TRACKING
    // =============================================
public function detailPaket($id)
{
    $user = Auth::guard('admin')->user();
    $role = $user->role;
    $courierId = $user->id;
    
    $paket = Shipment::with(['originBranch', 'destinationBranch'])
        ->where('id', $id)
        ->where('payment_status', 'paid')
        ->where(function($q) use ($courierId) {
            $q->where('courier_id', $courierId)
              ->orWhere('pickup_by_courier_id', $courierId);
        })
        ->firstOrFail();
    
    $trackings = ShipmentTracking::where('shipment_id', $id)
        ->orderBy('tracked_at', 'asc')
        ->get();
    
    // =============================================
    // HAPUS KODE INI! Jangan ubah status shipment otomatis
    // =============================================
    // $lastTracking = $trackings->last();
    // if ($lastTracking && $paket->status != $lastTracking->status) {
    //     $paket->status = $lastTracking->status;
    //     $paket->save();
    // }
    
    // Hitung stat untuk badge di sidebar
    $myPickupsCount = Shipment::where('pickup_by_courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->get()
        ->filter(function ($paket) {
            $pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
                ->where('status', 'picked_up')
                ->count();

            return $pickedUpCount < 3;
        })
        ->count();
    
    $myDeliveriesCount = Shipment::where('courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery', 'arrived_at_branch'])
        ->count();
    
    $stats = [
        'penjemputan_saya' => $myPickupsCount,
        'pengiriman_saya' => $myDeliveriesCount,
    ];
    
    return view('admin.detail-paket', compact('paket', 'trackings', 'role', 'stats'));
}
    
    // =============================================
    // TAMBAH TRACKING
    // =============================================
public function tambahTracking(Request $request)
{
    $request->validate([
        'shipment_id' => 'required|exists:shipments,id',
        'status' => 'required|string',
        'location' => 'required|string',
        'description' => 'nullable|string',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);
    
    $courierId = Auth::guard('admin')->id();
    $branchId = Auth::guard('admin')->user()->branch_id;
    $branchCity = Auth::guard('admin')->user()->branch->city ?? 'Cabang';
    
    $shipment = Shipment::find($request->shipment_id);
    
    // Cek apakah kurir berhak mengupdate paket ini
    $isPickupCourier = ($shipment->pickup_by_courier_id == $courierId);
    $isDeliveryCourier = ($shipment->courier_id == $courierId);
    
    if ((!$isPickupCourier && !$isDeliveryCourier) || $shipment->payment_status != 'paid') {
        return redirect()->back()->with('error', 'Anda tidak berhak mengupdate paket ini');
    }
    
    // =============================================
    // VALIDASI STATUS BERDASARKAN JENIS TUGAS
    // =============================================
    $allowedStatus = [];
    
    if ($isPickupCourier) {
        $pickedUpCount = ShipmentTracking::where('shipment_id', $shipment->id)
            ->where('status', 'picked_up')
            ->count();

        // hanya update ke picked_up kalau sudah tahap ke-3
        if ($pickedUpCount >= 3) {
            $shipment->status = 'picked_up';
        }
    } elseif ($isDeliveryCourier) {
        // KURIR PENGIRIMAN: bisa update sesuai alur
        $allowedStatus = [
            'picked_up' => ['in_transit'],
            'in_transit' => ['arrived_at_branch'],
            'arrived_at_branch' => ['out_for_delivery'],
            'out_for_delivery' => ['delivered']
        ];
        
        if (!in_array($request->status, $allowedStatus[$shipment->status] ?? [])) {
            return redirect()->back()->with('error', 'Status tidak valid untuk pengiriman');
        }
    } else {
        return redirect()->back()->with('error', 'Anda tidak berhak mengupdate paket ini');
    }
    
    DB::beginTransaction();
    try {
        // Upload foto jika ada
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $storedPath = $file->storeAs('tracking_photos', $fileName, 'public');
            $photoPath = 'tracking_photos/' . $fileName;
        }
        
        ShipmentTracking::create([
            'shipment_id' => $shipment->id,
            'status' => $request->status,
            'location' => $request->location,
            'description' => $request->description,
            'photo' => $photoPath,
            'branch_id' => $branchId,
            'courier_id' => $courierId,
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
        
        DB::commit();
        
        $message = 'Status berhasil diupdate ! ';
        return redirect()->back()->with('success', $message);
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}

    // =============================================
    // UPLOAD BUKTI CASH
    // =============================================
    public function uploadBuktiCash(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        
        $shipment = Shipment::findOrFail($id);
        
        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $shipment->payment_proof = $path;
            $shipment->payment_status = 'paid';
            $shipment->paid_at = now();
            $shipment->save();
        }
        
        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload');
    }
    
    // =============================================
    // SCAN ORDER
    // =============================================
public function scanOrder(Request $request)
{
    $request->validate(['tracking_number' => 'required|string']);
    
    $user = Auth::guard('admin')->user();
    $userRole = $user->role;
    $userId = $user->id;
    $branchId = $user->branch_id;
    
    // Debug: log tracking number yang dicari
    \Log::info('Scan Order - Tracking Number: ' . $request->tracking_number);
    
    $shipment = Shipment::where('tracking_number', $request->tracking_number)->first();
    
    // Debug: apakah shipment ditemukan?
    if (!$shipment) {
        \Log::info('Shipment NOT FOUND for tracking number: ' . $request->tracking_number);
        return response()->json(['success' => false, 'message' => 'Resi tidak ditemukan']);
    }
    
    \Log::info('Shipment FOUND: ID=' . $shipment->id . ', Status=' . $shipment->status);
    
    // SKIP dulu pengecekan payment_status untuk debugging
    // if ($shipment->payment_status != 'paid') {
    //     return response()->json(['success' => false, 'message' => 'Paket belum dibayar']);
    // }
    
    // Untuk courier: cek apakah resi adalah tugasnya
    if ($userRole == 'courier') {
        $isPickupCourier = ($shipment->pickup_by_courier_id == $userId);
        $isDeliveryCourier = ($shipment->courier_id == $userId);
        
        if (!$isPickupCourier && !$isDeliveryCourier) {
            return response()->json(['success' => false, 'message' => 'Resi bukan tugas Anda']);
        }
        
        $role = $isPickupCourier ? 'pickup' : 'delivery';
    } else {
        // Untuk admin & manager: bisa lihat semua resi
        $role = 'manager';
        
        // Cek apakah shipment terkait dengan branch user (untuk manager)
        if ($userRole == 'manager' && $branchId) {
            if ($shipment->origin_branch_id != $branchId && $shipment->destination_branch_id != $branchId) {
                return response()->json(['success' => false, 'message' => 'Resi tidak terdaftar di cabang Anda']);
            }
        }
    }
    
    return response()->json([
        'success' => true,
        'message' => 'Resi terverifikasi',
        'data' => [
            'id' => (int) $shipment->id,
            'tracking_number' => $shipment->tracking_number,
            'status' => $shipment->status,
            'sender_name' => $shipment->sender_name,
            'sender_address' => $shipment->sender_address,
            'receiver_name' => $shipment->receiver_name,
            'receiver_address' => $shipment->receiver_address,
            'role' => $role,
            'user_role' => $userRole,
            'created_at' => $shipment->created_at ? $shipment->created_at->format('d/m/Y') : '-'
        ]
    ]);
}
    
    // =============================================
    // CHART DATA
    // =============================================
    public function chartData(Request $request)
    {
        $period = $request->get('period', 'week');
        
        if ($period == 'week') {
            $dates = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('Y-m-d'));
            $labels = $dates->map(fn($date) => \Carbon\Carbon::parse($date)->format('D'));
        } elseif ($period == 'month') {
            $dates = collect(range(29, 0))->map(fn($i) => now()->subDays($i)->format('Y-m-d'));
            $labels = $dates->map(fn($date) => \Carbon\Carbon::parse($date)->format('d M'));
        } else {
            $dates = collect(range(11, 0))->map(fn($i) => now()->subMonths($i)->format('Y-m'));
            $labels = $dates->map(fn($date) => \Carbon\Carbon::parse($date)->format('M Y'));
        }
        
        $values = [];
        foreach ($dates as $date) {
            if ($period == 'year') {
                $count = Shipment::whereYear('created_at', substr($date, 0, 4))
                    ->whereMonth('created_at', substr($date, 5, 2))
                    ->count();
            } else {
                $count = Shipment::whereDate('created_at', $date)->count();
            }
            $values[] = $count;
        }
        
        return response()->json(['labels' => $labels, 'values' => $values]);
    }

    // DAFTAR PENJEMPUTAN SAYA
public function daftarPenjemputanSaya()
{
    $user = Auth::guard('admin')->user();
    $courierId = $user->id;
    $role = $user->role;
        
    $paketList = Shipment::where('pickup_by_courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->where('status', '!=', 'cancelled')  // TAMBAHKAN INI - Exclude cancelled
        ->where('status', '!=', 'cancel_request')  // TAMBAHKAN INI - Exclude cancel_request
        ->get()
        ->filter(function ($paket) {
            $pickedUpCount = \App\Models\ShipmentTracking::where('shipment_id', $paket->id)
                ->where('status', 'picked_up')
                ->count();

            return $pickedUpCount < 3;
        });
    
    // Load tracking terakhir untuk setiap paket
    foreach ($paketList as $paket) {
        $paket->lastTracking = ShipmentTracking::where('shipment_id', $paket->id)
            ->orderBy('tracked_at', 'desc')
            ->first();
        
        $paket->pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
            ->where('status', 'picked_up')
            ->count();
    }
    
    // Hitung stat untuk badge di sidebar
    $myPickupsCount = Shipment::where('pickup_by_courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->where('status', '!=', 'cancelled')  // TAMBAHKAN INI
        ->where('status', '!=', 'cancel_request')  // TAMBAHKAN INI
        ->get()
        ->filter(function ($paket) {
            $pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
                ->where('status', 'picked_up')
                ->count();

            return $pickedUpCount < 3;
        })
        ->count();
    
    $myDeliveriesCount = Shipment::where('courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery', 'arrived_at_branch'])
        ->where('status', '!=', 'cancelled')  // TAMBAHKAN INI
        ->where('status', '!=', 'cancel_request')  // TAMBAHKAN INI
        ->count();
    
    $stats = [
        'penjemputan_saya' => $myPickupsCount,
        'pengiriman_saya' => $myDeliveriesCount,
    ];
    
    return view('admin.penjemputan', compact('paketList', 'role', 'stats'));
}

public function daftarPengirimanSaya()
{
    $user = Auth::guard('admin')->user();
    $courierId = $user->id;
    $role = $user->role;
    
    $paketList = Shipment::where('courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery', 'arrived_at_branch'])
        ->orderBy('assigned_at', 'desc')
        ->get();
    
    // Hitung stat untuk badge di sidebar
    $myPickupsCount = Shipment::where('pickup_by_courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->get()
        ->filter(function ($paket) {
            $pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
                ->where('status', 'picked_up')
                ->count();

            return $pickedUpCount < 3;
        })
        ->count();
    
    $myDeliveriesCount = Shipment::where('courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery', 'arrived_at_branch'])
        ->count();
    
    $stats = [
        'penjemputan_saya' => $myPickupsCount,
        'pengiriman_saya' => $myDeliveriesCount,
    ];
    
    return view('admin.pengiriman', compact('paketList', 'role', 'stats'));
}

// =============================================
// RIWAYAT PENJEMPUTAN
// =============================================
public function riwayatPenjemputan()
{
    $user = Auth::guard('admin')->user();
    $courierId = $user->id;
    $role = $user->role;
    
    $paketList = Shipment::where('pickup_by_courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->get()
        ->filter(function ($paket) {
            $pickedUpCount = \App\Models\ShipmentTracking::where('shipment_id', $paket->id)
                ->where('status', 'picked_up')
                ->count();

            return $pickedUpCount >= 3; // ❗ masuk riwayat kalau sudah 3x
        });
    
    // Load tracking untuk setiap paket
    foreach ($paketList as $paket) {
        $paket->trackings = ShipmentTracking::where('shipment_id', $paket->id)
            ->orderBy('tracked_at', 'asc')
            ->get();
        $paket->lastTracking = $paket->trackings->last();
    }
    
    // Hitung stat untuk sidebar
    $myPickupsCount = Shipment::where('pickup_by_courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->get()
        ->filter(function ($paket) {
            $pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
                ->where('status', 'picked_up')
                ->count();

            return $pickedUpCount < 3;
        })
        ->count();
    
    $myDeliveriesCount = Shipment::where('courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery', 'arrived_at_branch'])
        ->count();
    
    $stats = [
        'penjemputan_saya' => $myPickupsCount,
        'pengiriman_saya' => $myDeliveriesCount,
    ];
    
    return view('admin.riwayat-penjemputan', compact('paketList', 'role', 'stats'));
}

// =============================================
// RIWAYAT PENGIRIMAN
// =============================================
public function riwayatPengiriman()
{
    $user = Auth::guard('admin')->user();
    $courierId = $user->id;
    $role = $user->role;
    
    // Ambil semua paket pengiriman yang sudah selesai (delivered)
    $paketList = Shipment::where('courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->whereIn('status', ['delivered'])
        ->orderBy('actual_delivery_date', 'desc')
        ->get();
    
    // Load tracking untuk setiap paket
    foreach ($paketList as $paket) {
        $paket->trackings = ShipmentTracking::where('shipment_id', $paket->id)
            ->orderBy('tracked_at', 'asc')
            ->get();
        $paket->lastTracking = $paket->trackings->last();
    }
    
    // Hitung stat untuk sidebar
    $myPickupsCount = Shipment::where('pickup_by_courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->get()
        ->filter(function ($paket) {
            $pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
                ->where('status', 'picked_up')
                ->count();

            return $pickedUpCount < 3;
        })
        ->count();
    
    $myDeliveriesCount = Shipment::where('courier_id', $courierId)
        ->where('payment_status', 'paid')
        ->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery', 'arrived_at_branch'])
        ->count();
    
    $stats = [
        'penjemputan_saya' => $myPickupsCount,
        'pengiriman_saya' => $myDeliveriesCount,
    ];
    
    return view('admin.riwayat-pengiriman', compact('paketList', 'role', 'stats'));
}

public function exportPengiriman()
{
    return Excel::download(
        new RiwayatPengirimanExport,
        'riwayat_pengiriman.xlsx'
    );
}

public function exportPenjemputan()
{
    return Excel::download(
        new RiwayatPenjemputanExport,
        'riwayat_penjemputan.xlsx'
    );
}

// =====================================================
// PROFILE METHODS FOR ADMIN
// =====================================================
public function profile()
{
    $user = Auth::guard('admin')->user();
    $role = $user->role;
    
    // Statistik berdasarkan role
    $stats = [];
    
    if ($role == 'courier') {
        $courierId = $user->id;
        
        // ========== HITUNG UNTUK BADGE SIDEBAR ==========
        $myPickupsCount = Shipment::where('pickup_by_courier_id', $courierId)
            ->where('payment_status', 'paid')
            ->get()
            ->filter(function ($paket) {
                $pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
                    ->where('status', 'picked_up')
                    ->count();
                return $pickedUpCount < 3;
            })
            ->count();
        
        $myDeliveriesCount = Shipment::where('courier_id', $courierId)
            ->where('payment_status', 'paid')
            ->whereIn('status', ['picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery'])
            ->count();
        
        // ========== UNTUK BADGE SIDEBAR ==========
        $stats['penjemputan_saya'] = $myPickupsCount;
        $stats['pengiriman_saya'] = $myDeliveriesCount;
        
        // ========== UNTUK TAMPILAN PROFILE ==========
        $stats['pending_pickups'] = $myPickupsCount;
        $stats['pending_deliveries'] = $myDeliveriesCount;
        
        // Riwayat selesai (penjemputan sudah 3x scan)
        $stats['completed_pickups'] = Shipment::where('pickup_by_courier_id', $courierId)
            ->where('payment_status', 'paid')
            ->get()
            ->filter(function ($paket) {
                $pickedUpCount = ShipmentTracking::where('shipment_id', $paket->id)
                    ->where('status', 'picked_up')
                    ->count();
                return $pickedUpCount >= 3;
            })
            ->count();
        
        // Pengiriman selesai
        $stats['completed_deliveries'] = Shipment::where('courier_id', $courierId)
            ->where('payment_status', 'paid')
            ->where('status', 'delivered')
            ->count();
        
    } elseif ($role == 'admin') {
        // Statistik untuk admin
        $stats = [
            'total_users' => User::count(),
            'total_shipments' => Shipment::count(),
            'total_revenue' => Shipment::where('payment_status', 'paid')->sum('total_price'),
            'total_customers' => Customer::count(),
            'total_branches' => Branch::count(),
        ];
        
    } elseif ($role == 'manager') {
        // Statistik untuk manager (berdasarkan cabangnya)
        $branchId = $user->branch_id;
        
        $stats = [
            'branch_shipments' => Shipment::where('origin_branch_id', $branchId)
                ->orWhere('destination_branch_id', $branchId)
                ->count(),
            'branch_revenue' => Shipment::where(function($q) use ($branchId) {
                    $q->where('origin_branch_id', $branchId)
                      ->orWhere('destination_branch_id', $branchId);
                })
                ->where('payment_status', 'paid')
                ->sum('total_price'),
            'active_shipments' => Shipment::where(function($q) use ($branchId) {
                    $q->where('origin_branch_id', $branchId)
                      ->orWhere('destination_branch_id', $branchId);
                })
                ->whereNotIn('status', ['delivered', 'cancelled'])
                ->count(),
            'total_couriers' => User::where('role', 'courier')
                ->where('branch_id', $branchId)
                ->count(),
        ];
        
    } elseif ($role == 'cashier') {
        // Statistik untuk kasir
        $stats = [
            'pending_payments' => Shipment::where('payment_status', 'unpaid')->count(),
            'today_payments' => Shipment::whereDate('paid_at', today())->count(),
            'today_revenue' => Shipment::whereDate('paid_at', today())
                ->where('payment_status', 'paid')
                ->sum('total_price'),
            'this_month_revenue' => Shipment::whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)
                ->where('payment_status', 'paid')
                ->sum('total_price'),
        ];
    }
    
    return view('admin.profile', compact('user', 'role', 'stats'));
}

public function updateProfile(Request $request)
{
    $user = Auth::guard('admin')->user();
    
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users,email,' . $user->id,  // <-- Ganti admins jadi users
        'phone' => 'required|string|max:15',
        'address' => 'nullable|string',
    ]);
    
    $user->name = $request->name;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->address = $request->address;
    $user->save();
    
    return redirect()->back()->with('success', 'Profil berhasil diperbarui');
}

public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:6|confirmed',
    ]);
    
    $user = Auth::guard('admin')->user();
    
    if (!Hash::check($request->current_password, $user->password)) {
        return redirect()->back()->with('error', 'Password lama tidak sesuai');
    }
    
    $user->password = Hash::make($request->new_password);
    $user->save();
    
    return redirect()->back()->with('success', 'Password berhasil diubah');
}

public function updatePhoto(Request $request)
{
    $request->validate([
        'photo' => 'required|image|max:2048'
    ]);
    
    $user = Auth::guard('admin')->user();
    
    if ($request->hasFile('photo')) {
        // Hapus foto lama jika ada
        if ($user->photo && file_exists(storage_path('app/public/' . $user->photo))) {
            unlink(storage_path('app/public/' . $user->photo));
        }
        
        $file = $request->file('photo');
        $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('admin_photos', $filename, 'public');
        $user->photo = $path;
        $user->save();
        
        return response()->json([
            'success' => true,
            'photo_url' => asset('storage/' . $path),
            'message' => 'Foto berhasil diupdate'
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Gagal mengupload foto'
    ], 400);
}

// =============================================
// CASHIER METHODS
// =============================================
public function cashierIndex()
{
    $user = Auth::guard('admin')->user();
    if ($user->role != 'cashier') {
        return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak');
    }
    
    $branchId = $user->branch_id;
    
    // Statistik
    $stats = [
        'pending_payments' => Shipment::where('payment_status', 'unpaid')->where('status', 'pending')->count(),
        'today_payments' => Shipment::whereDate('paid_at', today())->count(),
        'today_revenue' => Shipment::whereDate('paid_at', today())->where('payment_status', 'paid')->sum('total_price'),
        'this_month_revenue' => Shipment::whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->where('payment_status', 'paid')->sum('total_price'),
    ];
    
    // Pesanan yang belum dibayar
    $pendingOrders = Shipment::with(['originBranch', 'destinationBranch'])
        ->where('payment_status', 'unpaid')
        ->where('status', 'pending')
        ->where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)
              ->orWhere('destination_branch_id', $branchId);
        })
        ->orderBy('created_at', 'asc')
        ->get();
    
    // =============================================
    // RIWAYAT TRANSAKSI (SUDAH DIBAYAR)
    // =============================================
    
    // 1. Pengiriman dari cabang ini (origin branch = cabang cashier)
    $outgoingHistory = Shipment::with(['originBranch', 'destinationBranch'])
        ->where('payment_status', 'paid')
        ->where('origin_branch_id', $branchId)
        ->orderBy('paid_at', 'desc')
        ->limit(50)
        ->get();
    
    // 2. Pengiriman ke cabang ini (destination branch = cabang cashier / penerimaan)
    $incomingHistory = Shipment::with(['originBranch', 'destinationBranch'])
        ->where('payment_status', 'paid')
        ->where('destination_branch_id', $branchId)
        ->orderBy('paid_at', 'desc')
        ->limit(50)
        ->get();
    
    // =============================================
    // SEMUA PESANAN (BELUM DIBAYAR + SUDAH DIBAYAR)
    // =============================================
    
    // 1. Semua pengiriman dari cabang ini (origin_branch_id = cabang cashier)
    $outgoingAll = Shipment::with(['originBranch', 'destinationBranch'])
        ->where('origin_branch_id', $branchId)
        ->orderBy('created_at', 'desc')
        ->limit(100)
        ->get();
    
    // 2. Semua pengiriman ke cabang ini (destination_branch_id = cabang cashier) - PENERIMAAN
    $incomingAll = Shipment::with(['originBranch', 'destinationBranch'])
        ->where('destination_branch_id', $branchId)
        ->orderBy('created_at', 'desc')
        ->limit(100)
        ->get();
    
    // DEBUG: Cek jumlah data
    \Log::info('Cashier Dashboard - Branch ID: ' . $branchId);
    \Log::info('Outgoing All count: ' . $outgoingAll->count());
    \Log::info('Incoming All count: ' . $incomingAll->count());
    \Log::info('Outgoing History count: ' . $outgoingHistory->count());
    \Log::info('Incoming History count: ' . $incomingHistory->count());
    \Log::info('Pending Orders count: ' . $pendingOrders->count());
    
    return view('admin.cashier.index', compact(
        'stats', 
        'pendingOrders', 
        'outgoingHistory', 
        'incomingHistory',
        'outgoingAll',
        'incomingAll',
        'branchId'
    ));
}

public function cashierCreate()
{
    $user = Auth::guard('admin')->user();
    if ($user->role != 'cashier') {
        return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak');
    }
    
    $provinces = \App\Models\Province::orderBy('name')->get();
    $cities = \App\Models\City::orderBy('name')->get();
    $districts = \App\Models\District::orderBy('name')->get();
    
    // Debug: cek jumlah data
    \Log::info('Provinces count: ' . $provinces->count());
    \Log::info('Cities count: ' . $cities->count());
    
    // Ambil branch cashier
    $branch = Branch::find($user->branch_id);
    $branchCityName = $branch ? $branch->city : 'Makassar';
    
    // Cari city_id berdasarkan nama kota branch
    $branchCity = \App\Models\City::where('name', 'LIKE', '%' . $branchCityName . '%')->first();
    
    $branchProvinceId = $branchCity ? $branchCity->province_id : null;
    $branchCityId = $branchCity ? $branchCity->id : null;
    
    // Debug
    \Log::info('Branch: ' . ($branch ? $branch->name : 'null'));
    \Log::info('Branch City Name: ' . $branchCityName);
    \Log::info('Branch Province ID: ' . $branchProvinceId);
    \Log::info('Branch City ID: ' . $branchCityId);
    
    return view('admin.cashier.create-order', compact(
        'provinces', 
        'cities', 
        'districts', 
        'branchCityName', 
        'branchProvinceId', 
        'branchCityId',
        'branch'
    ));
}

public function cashierConfirmPayment(Request $request)
{
    $request->validate([
        'shipment_id' => 'required|exists:shipments,id',
        'payment_proof' => 'nullable|image|max:2048'
    ]);
    
    $shipment = Shipment::findOrFail($request->shipment_id);
    
    if ($shipment->payment_status == 'paid') {
        return response()->json(['success' => false, 'message' => 'Pesanan sudah dibayar']);
    }
    
    // Jika metode cash, langsung konfirmasi tanpa bukti
    // Jika metode transfer/e-wallet, upload bukti
    if ($shipment->payment_method != 'cash') {
        if (!$request->hasFile('payment_proof')) {
            return response()->json(['success' => false, 'message' => 'Bukti pembayaran harus diupload']);
        }
        
        $file = $request->file('payment_proof');
        $filename = time() . '_' . $shipment->tracking_number . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('payment_proofs', $filename, 'public');
        $shipment->payment_proof = $path;
    }
    
    $shipment->payment_status = 'paid';
    $shipment->paid_at = now();
    $shipment->save();
    
    // Buat tracking
    \App\Models\ShipmentTracking::create([
        'shipment_id' => $shipment->id,
        'status' => 'pending',
        'description' => 'Pembayaran telah dikonfirmasi oleh kasir, pesanan sedang diproses',
        'location' => 'Kasir',
        'tracked_at' => now()
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Pembayaran berhasil dikonfirmasi!'
    ]);
}

public function cashierDetailPaket($id)
{
    $user = Auth::guard('admin')->user();
    if ($user->role != 'cashier') {
        return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak');
    }
    
    $branchId = $user->branch_id;
    
    // Cashier bisa melihat paket yang origin_branch_id atau destination_branch_id = branch_id mereka
    $paket = Shipment::with(['originBranch', 'destinationBranch', 'trackings'])
        ->where('id', $id)
        ->where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)
              ->orWhere('destination_branch_id', $branchId);
        })
        ->firstOrFail();
    
    $trackings = ShipmentTracking::where('shipment_id', $id)
        ->orderBy('tracked_at', 'asc')
        ->get();
    
    return view('admin.cashier.detail-paket', compact('paket', 'trackings'));
}

public function cashierGetOrder($id)
{
    $order = Shipment::find($id);
    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan']);
    }
    return response()->json(['success' => true, 'data' => $order]);
}

public function cashierUpdateOrder(Request $request, $id)
{
    $order = Shipment::find($id);
    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan']);
    }
    
    // Update semua field dari request
    $order->sender_name = $request->sender_name;
    $order->sender_phone = $request->sender_phone;
    $order->sender_address = $request->sender_address;
    $order->sender_province_id = $request->sender_province_id;
    $order->sender_city_id = $request->sender_city_id;
    $order->sender_district_id = $request->sender_district_id;
    
    $order->receiver_name = $request->receiver_name;
    $order->receiver_phone = $request->receiver_phone;
    $order->receiver_address = $request->receiver_address;
    $order->receiver_province_id = $request->receiver_province_id;
    $order->receiver_city_id = $request->receiver_city_id;
    $order->receiver_district_id = $request->receiver_district_id;
    
    $order->item_name = $request->item_name;
    $order->total_weight = $request->total_weight;
    $order->quantity = $request->quantity;
    $order->notes = $request->notes;
    $order->shipping_cost = $request->shipping_cost;
    $order->total_price = $request->total_price;
    
    // Update service type
    if ($request->service_type) {
        $order->service_type = $request->service_type;
    }
    
    // Update package type
    if ($request->package_type) {
        $order->package_type = $request->package_type;
    }
    
    // Update item category
    if ($request->item_category) {
        $order->item_category = $request->item_category;
    }
    
    // Update asuransi
    if ($request->is_insured !== null) {
        $order->is_insured = $request->is_insured;
        $order->insurance_amount = $request->insurance_amount ?? 0;
    }
    
    // Update metode pengiriman
    if ($request->receiver_delivery_option) {
        $order->receiver_delivery_option = $request->receiver_delivery_option;
    }
    
    // Update pickup branch
    if ($request->pickup_branch_id) {
        $order->pickup_branch_id = $request->pickup_branch_id;
    }
    
    // Update payment method
    if ($request->payment_method) {
        $order->payment_method = $request->payment_method;
    }

    // ========== UPDATE DESTINATION BRANCH BERDASARKAN KOTA TUJUAN ==========
    if ($request->receiver_city_id) {
        $receiverCity = \App\Models\City::find($request->receiver_city_id);
        if ($receiverCity) {
            // Cari branch berdasarkan nama kota (tanpa "Kota" / "Kabupaten")
            $cityName = str_replace(['Kota ', 'Kabupaten '], '', $receiverCity->name);
            $destinationBranch = \App\Models\Branch::where('city', 'LIKE', '%' . $cityName . '%')->first();
            
            if ($destinationBranch) {
                $order->destination_branch_id = $destinationBranch->id;
            } else {
                // Jika tidak ditemukan, coba cari berdasarkan nama kota asli
                $destinationBranch = \App\Models\Branch::where('city', 'LIKE', '%' . $receiverCity->name . '%')->first();
                if ($destinationBranch) {
                    $order->destination_branch_id = $destinationBranch->id;
                }
            }
        }
    }
    
    // ========== UPDATE ORIGIN BRANCH BERDASARKAN KOTA ASAL ==========
    if ($request->sender_city_id) {
        $senderCity = \App\Models\City::find($request->sender_city_id);
        if ($senderCity) {
            $cityName = str_replace(['Kota ', 'Kabupaten '], '', $senderCity->name);
            $originBranch = \App\Models\Branch::where('city', 'LIKE', '%' . $cityName . '%')->first();
            if ($originBranch) {
                $order->origin_branch_id = $originBranch->id;
            }
        }
    }
        
    $order->save();
    
    return response()->json(['success' => true, 'message' => 'Pesanan berhasil diupdate']);
}

public function cashierDeleteOrder($id)
{
    $order = Shipment::find($id);
    if (!$order) {
        return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan']);
    }
    
    // Hapus tracking terkait
    ShipmentTracking::where('shipment_id', $id)->delete();
    $order->delete();
    
    return response()->json(['success' => true, 'message' => 'Pesanan berhasil dihapus']);
}

public function cashierEditOrder($id)
{
    $user = Auth::guard('admin')->user();
    if ($user->role != 'cashier') {
        return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak');
    }
    
    $shipment = Shipment::findOrFail($id);
    $provinces = \App\Models\Province::orderBy('name')->get();
    $cities = \App\Models\City::orderBy('name')->get();
    $districts = \App\Models\District::orderBy('name')->get();
    $branch = Branch::find($user->branch_id);
    
    return view('admin.cashier.edit-order', compact('shipment', 'provinces', 'cities', 'districts', 'branch'));
}

public function exportRiwayatPengirimanCashier()
{
    $user = Auth::guard('admin')->user();
    if ($user->role != 'cashier') {
        return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak');
    }
    
    $branchId = $user->branch_id;
    $branchName = $user->branch->name ?? 'Cabang';
    
    return Excel::download(
        new RiwayatPengirimanCashierExport($branchId),
        'Riwayat_Pengiriman_' . $branchName . '_' . date('Y-m-d') . '.xlsx'
    );
}

public function exportRiwayatPenerimaanCashier()
{
    $user = Auth::guard('admin')->user();
    if ($user->role != 'cashier') {
        return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak');
    }
    
    $branchId = $user->branch_id;
    $branchName = $user->branch->name ?? 'Cabang';
    
    return Excel::download(
        new RiwayatPenerimaanCashierExport($branchId),
        'Riwayat_Penerimaan_' . $branchName . '_' . date('Y-m-d') . '.xlsx'
    );
}

// =============================================
// ADMINISTRASI METHODS
// =============================================
public function administrasiIndex()
{
    $users = User::with('branch')->orderBy('created_at', 'desc')->get();
    $branches = Branch::all();
    $carousels = Carousel::orderBy('sort_order')->get();
    $logoMain = Logo::getLogo('logo_main');
    $logoWhite = Logo::getLogo('logo_white');
    $contactInfo = ContactInfo::first();
    $aboutUs = AboutUs::first();
    
    $websiteSettings = [
        'company_name' => WebsiteSetting::getValue('company_name'),
        'company_tagline' => WebsiteSetting::getValue('company_tagline'),
        'meta_description' => WebsiteSetting::getValue('meta_description'),
        'meta_keywords' => WebsiteSetting::getValue('meta_keywords'),
        'google_analytics' => WebsiteSetting::getValue('google_analytics'),
        'facebook_pixel' => WebsiteSetting::getValue('facebook_pixel'),
        'primary_color' => WebsiteSetting::getValue('primary_color', '#e60012'),
        'secondary_color' => WebsiteSetting::getValue('secondary_color', '#1a1a2e'),
        'text_color' => WebsiteSetting::getValue('text_color', '#333333'),
    ];
    
    return view('admin.administrasi.index', compact('users', 'branches', 'carousels', 'logoMain', 'logoWhite', 'contactInfo', 'aboutUs', 'websiteSettings'));
}

public function addUser(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'role' => 'required|in:admin,manager,cashier,courier',
    ]);
    
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'branch_id' => $request->branch_id,
        'is_active' => true,
    ]);
    
    return response()->json(['success' => true]);
}

public function deleteUser($id)
{
    $user = User::findOrFail($id);
    if ($user->role == 'admin') {
        return response()->json(['success' => false, 'message' => 'Admin tidak dapat dihapus']);
    }
    $user->delete();
    return response()->json(['success' => true]);
}

public function saveSettings(Request $request)
{
    $settings = [
        'company_name', 
        'company_tagline', 
        'meta_description', 
        'meta_keywords', 
        'google_analytics', 
        'facebook_pixel', 
        'primary_color', 
        'secondary_color', 
        'text_color'
    ];
    
    try {
        foreach ($settings as $key) {
            // Cek apakah request memiliki value untuk key tersebut
            $value = $request->input($key);
            if ($value !== null) {
                WebsiteSetting::setValue($key, $value);
            }
        }
        return response()->json(['success' => true, 'message' => 'Pengaturan berhasil disimpan']);
    } catch (\Exception $e) {
        \Log::error('Save settings error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()], 500);
    }
}

public function saveContact(Request $request)
{
    $contact = ContactInfo::first();
    if (!$contact) {
        $contact = new ContactInfo();
    }
    
    $contact->fill($request->all());
    $contact->save();
    
    return response()->json(['success' => true]);
}

public function saveAbout(Request $request)
{
    try {
        $about = AboutUs::first();
        if (!$about) {
            $about = new AboutUs();
        }
        
        // Hanya update kolom yang ada
        $about->title = $request->title;
        $about->description = $request->description;
        $about->vision = $request->vision;
        $about->mission = $request->mission;
        $about->is_active = $request->has('is_active') ? 1 : 0;
        
        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($about->image && file_exists(public_path($about->image))) {
                @unlink(public_path($about->image));
            }
            
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $path = $file->storeAs('about', $filename, 'public');
            $about->image = '/storage/' . $path;
        }
        
        $about->save();
        
        return response()->json([
            'success' => true,
            'message' => 'About Us berhasil disimpan'
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Save About Us error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

public function uploadLogo(Request $request)
{
    try {
        if ($request->hasFile('logo_main')) {
            $file = $request->file('logo_main');
            $filename = 'logo_main_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('logos', $filename, 'public');
            $storagePath = '/storage/' . $path;
            
            // Simpan ke database Logo
            $logo = Logo::where('name', 'logo_main')->first();
            if ($logo) {
                $logo->path = $storagePath;
                $logo->is_active = true;
                $logo->save();
            } else {
                Logo::create([
                    'name' => 'logo_main',
                    'path' => $storagePath,
                    'is_active' => true,
                ]);
            }
        }
        
        if ($request->hasFile('logo_white')) {
            $file = $request->file('logo_white');
            $filename = 'logo_white_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('logos', $filename, 'public');
            $storagePath = '/storage/' . $path;
            
            // Simpan ke database Logo
            $logo = Logo::where('name', 'logo_white')->first();
            if ($logo) {
                $logo->path = $storagePath;
                $logo->is_active = true;
                $logo->save();
            } else {
                Logo::create([
                    'name' => 'logo_white',
                    'path' => $storagePath,
                    'is_active' => true,
                ]);
            }
        }
        
        // ========== REDIRECT KE HALAMAN ADMINISTRASI ==========
        return redirect()->route('admin.index')->with('success', 'Logo berhasil diupload');
        
    } catch (\Exception $e) {
        return redirect()->route('admin.index')->with('error', 'Gagal upload logo: ' . $e->getMessage());
    }
}

public function addCarousel(Request $request)
{
    $carousel = new Carousel();
    $carousel->fill($request->all());
    
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('carousels', 'public');
        $carousel->image = '/storage/' . $path;
    }
    
    $carousel->save();
    
    return response()->json(['success' => true]);
}

// About Us
public function aboutUs()
{
    $aboutUs = AboutUs::first();
    return view('admin.administrasi.about-us', compact('aboutUs'));
}

// Contact
public function contact()
{
    $contactInfo = ContactInfo::first();
    return view('admin.administrasi.contact', compact('contactInfo'));
}

// Carousel
public function carousel()
{
    $carousels = Carousel::orderBy('sort_order')->get();
    return view('admin.administrasi.carousel', compact('carousels'));
}

// Kurir Management
public function kurir()
{
    $kurirs = User::where('role', 'courier')->with('branch')->orderBy('created_at', 'desc')->get();
    $branches = Branch::all();
    return view('admin.administrasi.kurir', compact('kurirs', 'branches'));
}

public function addKurir(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'phone' => 'required|string|max:15',
    ]);
    
    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'courier',
        'branch_id' => $request->branch_id,
        'phone' => $request->phone,
        'address' => $request->address,
        'is_active' => true,
    ]);
    
    return response()->json(['success' => true]);
}

public function deleteKurir($id)
{
    $user = User::findOrFail($id);
    if ($user->role == 'courier') {
        $user->delete();
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false, 'message' => 'Bukan data kurir']);
}

// Pengiriman
public function pengiriman()
{
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    $role = $user->role;
    
    // Ambil semua branch untuk filter dropdown
    $branches = Branch::all();
    
    // Jika admin dan ada filter branch di session, gunakan itu
    if ($role == 'admin') {
        $filterBranchId = session('admin_branch_filter');
        if ($filterBranchId) {
            $branchId = $filterBranchId;
        }
    }
    
    // Hanya tampilkan kurir dari branch yang dipilih
    $couriers = User::where('role', 'courier')
        ->where('is_active', true)
        ->where('branch_id', $branchId)
        ->get();
    
    // =============================================
    // PENGIRIMAN PERLU KURIR
    // Hanya yang receiver_delivery_option = 'delivery' (diantar ke rumah)
    // =============================================
    $pendingDeliveries = Shipment::where('payment_status', 'paid')
        ->whereIn('status', ['pending', 'picked_up'])
        ->whereNull('courier_id')
        ->where('destination_branch_id', $branchId)
        ->where('receiver_delivery_option', 'delivery')  // ← HANYA YANG DIANTAR
        ->orderBy('created_at', 'asc')
        ->get();
    
    // =============================================
    // PENGIRIMAN AKTIF
    // 1. Delivery (diantar) - sudah ada kurir & belum selesai
    // 2. Pickup Branch (ambil di cabang) - langsung aktif tanpa kurir
    // =============================================
    $activeDeliveries = Shipment::with('courier')
        ->where('payment_status', 'paid')
        ->whereNotIn('status', ['delivered', 'cancelled'])
        ->where('destination_branch_id', $branchId)
        ->where(function($q) {
            // Delivery: harus ada kurir
            $q->where(function($sub) {
                $sub->where('receiver_delivery_option', 'delivery')
                    ->whereNotNull('courier_id');
            })
            // Pickup Branch: langsung masuk (tanpa kurir)
            ->orWhere('receiver_delivery_option', 'pickup_branch');
        })
        ->orderByRaw("FIELD(status, 'pending', 'picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery')")
        ->orderBy('updated_at', 'desc')
        ->get();
    
    return view('admin.administrasi.pengiriman', compact('pendingDeliveries', 'activeDeliveries', 'couriers', 'branches'));
}

// Set branch filter untuk admin
public function setBranchFilter(Request $request)
{
    if ($request->branch_id) {
        session(['admin_branch_filter' => $request->branch_id]);
    } else {
        session()->forget('admin_branch_filter');
    }
    return response()->json(['success' => true]);
}

public function clearBranchFilter()
{
    session()->forget('admin_branch_filter');
    return response()->json(['success' => true]);
}

// Penjemputan
public function penjemputan()
{
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    $role = $user->role;
    
    // Ambil semua branch untuk filter dropdown
    $branches = Branch::all();
    
    // Jika admin dan ada filter branch di session, gunakan itu
    if ($role == 'admin') {
        $filterBranchId = session('admin_branch_filter');
        if ($filterBranchId) {
            $branchId = $filterBranchId;
        }
    }
    
    // Hanya tampilkan kurir dari branch yang dipilih
    $couriers = User::where('role', 'courier')
        ->where('is_active', true)
        ->when($branchId, function($q) use ($branchId) {
            return $q->where('branch_id', $branchId);
        })
        ->get();
    
    // =============================================
    // PENJEMPUTAN MENUNGGU KURIR (PICKUP)
    // - payment_status = paid
    // - belum ada kurir (pickup_by_courier_id = NULL)
    // - delivery_type = 'pickup' (jemput ke rumah customer)
    // - pickup_date dan pickup_time TIDAK NULL (ada jadwal)
    // =============================================
    $pendingPickups = Shipment::where('payment_status', 'paid')
        ->whereNull('pickup_by_courier_id')
        ->where('delivery_type', 'pickup')
        ->whereNotNull('pickup_date')
        ->whereNotNull('pickup_time')
        ->when($branchId, function($q) use ($branchId) {
            return $q->where('origin_branch_id', $branchId);
        })
        ->orderBy('pickup_date', 'asc')
        ->orderBy('pickup_time', 'asc')
        ->get();
    
    // =============================================
    // PENJEMPUTAN AKTIF
    // Sudah ada kurir, tapi status belum delivered
    // Termasuk:
    // 1. Pickup yang sedang dijemput (pickup_date ada)
    // 2. Dropoff yang sudah ada di cabang (pickup_date NULL)
    // =============================================
    $activePickups = Shipment::where('payment_status', 'paid')
        ->whereNotIn('status', ['delivered', 'cancelled'])
        ->where(function($q) {
            // Pickup: HARUS ada kurir (pickup_by_courier_id NOT NULL)
            $q->where(function($sub) {
                $sub->where('delivery_type', 'pickup')
                    ->whereNotNull('pickup_by_courier_id');  // ← Kunci utama
            })
            // Dropoff: langsung masuk
            ->orWhere('delivery_type', 'dropoff');
        })
        ->when($branchId, function($q) use ($branchId) {
            return $q->where('origin_branch_id', $branchId);
        })
        ->orderBy('updated_at', 'desc')
        ->get();
    
    return view('admin.administrasi.penjemputan', compact('pendingPickups', 'activePickups', 'couriers', 'branches'));
}


public function assignCourier(Request $request, $id)
{
    $shipment = Shipment::findOrFail($id);
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    
    // Cek apakah kurir berada di branch yang sama
    $courier = User::find($request->courier_id);
    
    if ($user->role != 'admin' && $courier->branch_id != $branchId) {
        return response()->json(['success' => false, 'message' => 'Kurir harus dari cabang yang sama']);
    }
    
    if ($request->type == 'delivery') {
        $shipment->courier_id = $request->courier_id;
        $shipment->assigned_at = now();
    } else {
        $shipment->pickup_by_courier_id = $request->courier_id;
    }
    
    $shipment->save();
    
    return response()->json(['success' => true]);
}

// Tracking
public function tracking(Request $request)
{
    // DEBUG: Lihat parameter yang masuk
    \Log::info('Tracking Request:', [
        'search' => $request->search,
        'status' => $request->status,
        'all_params' => $request->all()
    ]);
    
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    $role = $user->role;
    
    $query = Shipment::with(['originBranch', 'destinationBranch', 'courier', 'pickupCourier']);
    
    // =============================================
    // FILTER BRANCH (JANGAN DIUBAH)
    // =============================================
    if ($role == 'admin') {
        $filterBranchId = session('admin_branch_filter');
        if ($filterBranchId) {
            $query->where(function($q) use ($filterBranchId) {
                $q->where('origin_branch_id', $filterBranchId)
                  ->orWhere('destination_branch_id', $filterBranchId);
            });
        } else {
            $query->where(function($q) use ($branchId) {
                $q->where('origin_branch_id', $branchId)
                  ->orWhere('destination_branch_id', $branchId);
            });
        }
    } 
    elseif ($role == 'manager' || $role == 'cashier') {
        $query->where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)
              ->orWhere('destination_branch_id', $branchId);
        });
    }
    
    // =============================================
    // SEARCH BY TRACKING NUMBER (PAKAI has ANY)
    // =============================================
    if ($request->has('search') && !empty($request->search)) {
        $search = trim($request->search);
        $query->where('tracking_number', 'LIKE', '%' . $search . '%');
    }
    
    // =============================================
    // FILTER BY STATUS (PAKAI has ANY)
    // =============================================
    if ($request->has('status') && !empty($request->status)) {
        $query->where('status', $request->status);
    }
    
    // Urutkan dari yang terbaru
    $shipments = $query->orderBy('created_at', 'desc')->paginate(20);
    
    // Kirim parameter ke view
    return view('admin.administrasi.tracking', compact('shipments'))->with([
        'searchValue' => $request->search,
        'statusValue' => $request->status
    ]);
}

// Messages
public function message()
{
    $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(20);
    return view('admin.administrasi.message', compact('messages'));
}

public function getMessage($id)
{
    $message = ContactMessage::findOrFail($id);
    return response()->json($message);
}

public function markMessageRead($id)
{
    $message = ContactMessage::findOrFail($id);
    $message->is_read = true;
    $message->save();
    return response()->json(['success' => true]);
}

public function deleteMessage($id)
{
    ContactMessage::findOrFail($id)->delete();
    return response()->json(['success' => true]);
}

// Di dalam class Shipment

public function pickupCourier()
{
    return $this->belongsTo(User::class, 'pickup_by_courier_id');
}

public function deliveryCourier()
{
    return $this->belongsTo(User::class, 'courier_id');
}

public function detailPaketAdmin($id)
{
    $user = Auth::guard('admin')->user();
    $role = $user->role;
    
    // Untuk admin, manager, cashier - tanpa filter kurir
    $paket = Shipment::with(['originBranch', 'destinationBranch', 'courier', 'pickupCourier'])
        ->findOrFail($id);
    
    $trackings = ShipmentTracking::where('shipment_id', $id)
        ->orderBy('tracked_at', 'asc')
        ->get();
    
    return view('admin.administrasi.detail-paket', compact('paket', 'trackings', 'role'));
}

public function updateStatusPaket(Request $request, $id)
{
    $shipment = Shipment::findOrFail($id);
    $user = Auth::guard('admin')->user();
    
    if ($shipment->status == 'pending' && is_null($shipment->pickup_by_courier_id)) {
        // Kurir mengambil tugas penjemputan
        $shipment->pickup_by_courier_id = $user->id;
        $shipment->status = 'picked_up';
        $shipment->save();
        
        return redirect()->back()->with('success', 'Berhasil mengambil tugas penjemputan');
    }
    
    if ($shipment->status == 'arrived_at_branch' && is_null($shipment->courier_id)) {
        // Kurir mengambil tugas pengiriman
        $shipment->courier_id = $user->id;
        $shipment->assigned_at = now();
        $shipment->save();
        
        return redirect()->back()->with('success', 'Berhasil mengambil tugas pengiriman');
    }
    
    return redirect()->back()->with('error', 'Tidak dapat mengambil tugas ini');
}

public function updateTracking($id)
{
    $user = Auth::guard('admin')->user();
    $role = $user->role;
    
    // Ambil data paket
    $paket = Shipment::with(['originBranch', 'destinationBranch', 'courier', 'pickupCourier'])
        ->findOrFail($id);
    
    // Ambil riwayat tracking
    $trackings = ShipmentTracking::where('shipment_id', $id)
        ->orderBy('tracked_at', 'asc')
        ->get();
    
    return view('admin.administrasi.update-tracking', compact('paket', 'trackings', 'role'));
}

// =============================================
// ADMIN UPDATE TRACKING - KHUSUS UNTUK ADMIN, MANAGER, CASHIER
// =============================================
public function adminUpdateTracking(Request $request, $id)
{
    $request->validate([
        'status' => 'required|string',
        'location' => 'required|string',
        'description' => 'nullable|string',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);
    
    $user = Auth::guard('admin')->user();
    $userRole = $user->role;
    
    // Hanya admin, manager, cashier yang bisa akses
    if (!in_array($userRole, ['admin', 'manager', 'cashier'])) {
        return redirect()->back()->with('error', 'Anda tidak memiliki akses ke fitur ini');
    }
    
    $shipment = Shipment::findOrFail($id);
    $branchId = $user->branch_id;
    
    DB::beginTransaction();
    try {
        // Upload foto jika ada
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $storedPath = $file->storeAs('tracking_photos', $fileName, 'public');
            $photoPath = 'tracking_photos/' . $fileName;
        }
        
        // Simpan tracking
        ShipmentTracking::create([
            'shipment_id' => $shipment->id,
            'status' => $request->status,
            'location' => $request->location,
            'description' => $request->description,
            'photo' => $photoPath,
            'branch_id' => $branchId,
            'courier_id' => $user->id,
            'tracked_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        // Update status shipment
        $oldStatus = $shipment->status;
        $shipment->status = $request->status;
        
        if ($request->status == 'delivered') {
            $shipment->actual_delivery_date = now();
        }
        
        $shipment->save();
        
        DB::commit();
        
        $statusText = ucfirst(str_replace('_', ' ', $request->status));
        return redirect()->back()->with('success', "Status berhasil diupdate dari $oldStatus menjadi $statusText");
        
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal mengupdate status: ' . $e->getMessage());
    }
}

// Edit User (hanya untuk kurir)
public function editUser($id)
{
    $user = User::findOrFail($id);
    
    // Hanya kurir yang bisa diedit
    if ($user->role != 'courier') {
        return redirect()->route('admin.index')->with('error', 'Hanya user dengan role Kurir yang dapat diedit');
    }
    
    $branches = Branch::all();
    
    return view('admin.administrasi.edit-user', compact('user', 'branches'));
}

// Update User (hanya untuk kurir)
public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);
    
    // Hanya kurir yang bisa diupdate
    if ($user->role != 'courier') {
        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Hanya user dengan role Kurir yang dapat diedit']);
        }
        return redirect()->back()->with('error', 'Hanya user dengan role Kurir yang dapat diedit');
    }
    
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users,email,' . $id,
        'phone' => 'nullable|string|max:15',
        'address' => 'nullable|string',
        'branch_id' => 'nullable|exists:branches,id',
        'is_active' => 'nullable|in:0,1',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'password' => 'nullable|min:6|confirmed',
    ]);
    
    try {
        // Update data
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->branch_id = $request->branch_id;
        $user->is_active = $request->is_active ? 1 : 0;
        
        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        // Update foto jika ada
        if ($request->hasFile('photo')) {
            if ($user->photo && file_exists(storage_path('app/public/' . $user->photo))) {
                unlink(storage_path('app/public/' . $user->photo));
            }
            $file = $request->file('photo');
            $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('admin_photos', $filename, 'public');
            $user->photo = $path;
        }
        
        $user->save();
        
        // Response untuk AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'User berhasil diupdate'
            ]);
        }
        
        // Response untuk form biasa
        return redirect()->route('admin.index')->with('success', 'User berhasil diupdate');
        
    } catch (\Exception $e) {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false, 
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
        return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

// Edit Carousel
public function editCarousel($id)
{
    $carousel = Carousel::findOrFail($id);
    return view('admin.administrasi.edit-carousel', compact('carousel'));
}

// Update Carousel
public function updateCarousel(Request $request, $id)
{
    $carousel = Carousel::findOrFail($id);
    
    $request->validate([
        'title' => 'required|string|max:255',
        'subtitle' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'button_text' => 'nullable|string|max:100',
        'button_link' => 'nullable|string|max:255',
        'bg_color' => 'nullable|string|max:7',
        'sort_order' => 'nullable|integer',
        'is_active' => 'nullable|in:0,1',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);
    
    try {
        // Update data
        $carousel->title = $request->title;
        $carousel->subtitle = $request->subtitle;
        $carousel->description = $request->description;
        $carousel->button_text = $request->button_text;
        $carousel->button_link = $request->button_link;
        $carousel->bg_color = $request->bg_color;
        $carousel->sort_order = $request->sort_order ?? 0;
        $carousel->is_active = $request->is_active ? 1 : 0;
        
        // Upload gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($carousel->image && file_exists(public_path($carousel->image))) {
                unlink(public_path($carousel->image));
            }
            
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $path = $file->storeAs('carousels', $filename, 'public');
            $carousel->image = '/storage/' . $path;
        }
        
        $carousel->save();
        
        // Redirect ke halaman administrasi dengan notifikasi success
        return redirect()->route('admin.index')->with('success', 'Slide banner berhasil diupdate');
        
    } catch (\Exception $e) {
        // Redirect ke halaman administrasi dengan notifikasi error
        return redirect()->route('admin.index')->with('error', 'Gagal mengupdate slide banner: ' . $e->getMessage());
    }
}

// =============================================
// PENGAJUAN PEMBATALAN
// =============================================
public function pengajuanPembatalan()
{
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    $role = $user->role;
    
    $query = CancelRequest::with(['shipment', 'customer']);
    
    // Filter berdasarkan branch (hanya tampilkan pengajuan dari shipment yang origin_branch_id = branch user)
    if ($branchId) {
        $query->whereHas('shipment', function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId);
        });
    }
    
    $cancelRequests = $query->orderBy('requested_at', 'desc')->get();
    
    // Statistik
    $stats = [
        'total' => $cancelRequests->count(),
        'pending' => $cancelRequests->where('status', 'pending')->count(),
        'approved' => $cancelRequests->where('status', 'approved')->count(),
        'rejected' => $cancelRequests->where('status', 'rejected')->count(),
    ];
    
    return view('admin.administrasi.pengajuan-pembatalan', compact('cancelRequests', 'stats', 'role'));
}

// Update pengajuan pembatalan (approve/reject)
public function updatePengajuanPembatalan(Request $request, $id)
{
    $cancelRequest = CancelRequest::findOrFail($id);
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    
    // Validasi branch
    if ($cancelRequest->shipment->origin_branch_id != $branchId && $user->role != 'admin') {
        return response()->json(['success' => false, 'message' => 'Anda tidak memiliki akses ke pengajuan ini']);
    }
    
    $request->validate([
        'status' => 'required|in:approved,rejected',
    ]);
    
    try {
        $shipment = $cancelRequest->shipment;
        
        if ($request->status == 'approved') {
            // SETUJUI: Ubah status shipment menjadi cancelled
            $cancelRequest->status = 'approved';
            $cancelRequest->processed_at = now();
            $cancelRequest->save();
            
            $shipment->status = 'cancelled';
            $shipment->save();
            
            // Tambah tracking pembatalan
            \App\Models\ShipmentTracking::create([
                'shipment_id' => $shipment->id,
                'status' => 'cancelled',
                'location' => 'System',
                'description' => 'Pengajuan pembatalan disetujui oleh admin. Pesanan dibatalkan.',
                'tracked_at' => now(),
                'branch_id' => $branchId,
                'courier_id' => $user->id,
            ]);
            
            $message = 'Pengajuan pembatalan berhasil disetujui. Pesanan telah dibatalkan.';
            
        } else {
            // TOLAK: Ubah status shipment kembali ke pending
            $cancelRequest->status = 'rejected';
            $cancelRequest->processed_at = now();
            $cancelRequest->save();
            
            $shipment->status = 'pending';
            $shipment->save();
            
            // Tambah tracking penolakan
            \App\Models\ShipmentTracking::create([
                'shipment_id' => $shipment->id,
                'status' => 'pending',
                'location' => 'System',
                'description' => 'Pengajuan pembatalan ditolak oleh admin. Pesanan akan diproses kembali.',
                'tracked_at' => now(),
                'branch_id' => $branchId,
                'courier_id' => $user->id,
            ]);
            
            $message = 'Pengajuan pembatalan ditolak. Status pesanan kembali ke Pending.';
        }
        
        return response()->json(['success' => true, 'message' => $message]);
        
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
    }
}

// Manager Dashboard - Halaman utama
public function managerDashboard()
{
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    
    $stats = [
        'total_shipments' => Shipment::where('origin_branch_id', $branchId)->orWhere('destination_branch_id', $branchId)->count(),
        'branch_revenue' => Shipment::where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)->orWhere('destination_branch_id', $branchId);
        })->where('payment_status', 'paid')->sum('total_price'),
        'active_shipments' => Shipment::where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)->orWhere('destination_branch_id', $branchId);
        })->whereNotIn('status', ['delivered', 'cancelled'])->count(),
        'total_couriers' => User::where('role', 'courier')->where('branch_id', $branchId)->count(),
    ];
    
    return view('admin.manager.dashboard', compact('stats'));
}

// Monitoring Pengiriman
// Monitoring Pengiriman dengan filter tanggal
public function managerMonitoring(Request $request)
{
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    
    $query = Shipment::with(['originBranch', 'destinationBranch', 'courier'])
        ->where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)
              ->orWhere('destination_branch_id', $branchId);
        });
    
    // Filter search by tracking number
    if ($request->search) {
        $query->where('tracking_number', 'LIKE', '%' . $request->search . '%');
    }
    
    // Filter by status
    if ($request->status) {
        $query->where('status', $request->status);
    }
    
    // Filter by date range
    if ($request->from_date) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }
    
    if ($request->to_date) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }
    
    $shipments = $query->orderBy('created_at', 'desc')->paginate(20);
    
    // Simpan filter ke session untuk export
    session([
        'export_from_date' => $request->from_date,
        'export_to_date' => $request->to_date,
        'export_status' => $request->status,
        'export_search' => $request->search,
    ]);
    
    return view('admin.manager.monitoring-pengiriman', compact('shipments'));
}

// Export ke Excel berdasarkan filter
public function managerExportShipments(Request $request)
{
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    
    $query = Shipment::with(['originBranch', 'destinationBranch', 'courier'])
        ->where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)
              ->orWhere('destination_branch_id', $branchId);
        });
    
    // Gunakan filter dari session atau request
    $fromDate = $request->from_date ?? session('export_from_date');
    $toDate = $request->to_date ?? session('export_to_date');
    $status = $request->status ?? session('export_status');
    $search = $request->search ?? session('export_search');
    
    if ($search) {
        $query->where('tracking_number', 'LIKE', '%' . $search . '%');
    }
    
    if ($status) {
        $query->where('status', $status);
    }
    
    if ($fromDate) {
        $query->whereDate('created_at', '>=', $fromDate);
    }
    
    if ($toDate) {
        $query->whereDate('created_at', '<=', $toDate);
    }
    
    $shipments = $query->orderBy('created_at', 'desc')->get();
    
    // Buat nama file
    $filename = 'Laporan_Pengiriman_' . date('Y-m-d_H-i-s') . '.xlsx';
    
    return Excel::download(new ShipmentExport($shipments), $filename);
}

// Manajemen User
public function managerUsers()
{
    $users = User::with('branch')->orderBy('created_at', 'desc')->get();
    $branches = Branch::all();
    
    return view('admin.manager.manajemen-user', compact('users', 'branches'));
}

// Data Customer
public function managerCustomers()
{
    $customers = Customer::orderBy('created_at', 'desc')->paginate(20);
    
    foreach ($customers as $customer) {
        $customer->total_shipments = Shipment::where('sender_id', $customer->id)->count();
        $customer->total_spent = Shipment::where('sender_id', $customer->id)
            ->where('payment_status', 'paid')
            ->sum('total_price');
    }
    
    return view('admin.manager.data-customer', compact('customers'));
}

// Laporan
public function managerReports()
{
    $user = Auth::guard('admin')->user();
    $branchId = $user->branch_id;
    
    $reportShipments = Shipment::with(['originBranch', 'destinationBranch'])
        ->where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)->orWhere('destination_branch_id', $branchId);
        })
        ->whereMonth('created_at', now()->month)
        ->orderBy('created_at', 'desc')
        ->get();
    
    return view('admin.manager.laporan', compact('reportShipments'));
}

public function getUserDetail($id)
{
    $user = User::with('branch')->findOrFail($id);
    return response()->json($user);
}

// Manager - Edit User
public function managerEditUser($id)
{
    $user = User::findOrFail($id);
    $branches = Branch::all();
    
    return view('admin.manager.edit-user', compact('user', 'branches'));
}

// Manager - Update User
public function managerUpdateUser(Request $request, $id)
{
    $user = User::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users,email,' . $id,
        'phone' => 'nullable|string|max:15',
        'address' => 'nullable|string',
        'branch_id' => 'nullable|exists:branches,id',
        'is_active' => 'nullable|in:0,1',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'password' => 'nullable|min:6|confirmed',
    ]);
    
    try {
        // Update data
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->branch_id = $request->branch_id;
        $user->is_active = $request->is_active ? 1 : 0;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        if ($request->hasFile('photo')) {
            if ($user->photo && file_exists(storage_path('app/public/' . $user->photo))) {
                unlink(storage_path('app/public/' . $user->photo));
            }
            $file = $request->file('photo');
            $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('admin_photos', $filename, 'public');
            $user->photo = $path;
        }
        
        $user->save();
        
        // REDIRECT - BUKAN RETURN JSON
        return redirect()->route('admin.users')->with('success', 'User berhasil diupdate');
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

/**
 * Delete user (soft delete or permanent)
 */
public function managerDeleteUser($id)
{
    try {
        $user = User::findOrFail($id);
        
        // Cek jangan sampai menghapus diri sendiri
        $currentUserId = Auth::guard('admin')->id();
        if ($user->id == $currentUserId) {
            return response()->json([
                'success' => false, 
                'message' => 'Tidak dapat menghapus akun sendiri'
            ], 400);
        }
        
        // Cek jangan hapus admin
        if ($user->role == 'admin') {
            return response()->json([
                'success' => false, 
                'message' => 'Tidak dapat menghapus user dengan role Admin'
            ], 400);
        }
        
        // Hapus user
        $user->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'User berhasil dihapus'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Add user - Universal method untuk semua role
 */
public function managerAddUser(Request $request)
{
    try {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,manager,cashier,courier',
            'branch_id' => 'nullable|exists:branches,id',
        ]);

        // Cek permission: hanya admin yang bisa menambah admin
        $currentUser = Auth::guard('admin')->user();
        if ($request->role == 'admin' && $currentUser->role != 'admin') {
            return redirect()->route('admin.users')->with('error', 'Hanya Admin yang dapat menambahkan user dengan role Admin');
        }

        // Admin tidak perlu branch
        $branchId = $request->branch_id;
        if ($request->role == 'admin') {
            $branchId = null;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'branch_id' => $branchId,
            'is_active' => true,
            'phone' => $request->phone ?? null,
            'address' => $request->address ?? null,
        ]);

        // ✅ REDIRECT KE HALAMAN admin.users (BENAR)
        return redirect()->route('admin.users')->with('success', 'User ' . $user->name . ' berhasil ditambahkan sebagai ' . ucfirst($user->role));
        
    } catch (\Exception $e) {
        // ✅ REDIRECT KE HALAMAN admin.users dengan error (BENAR)
        return redirect()->route('admin.users')->with('error', 'Gagal menambahkan user: ' . $e->getMessage());
    }
}

/**
 * Get customer detail for modal
 */
public function managerGetCustomer($id)
{
    try {
        $customer = Customer::findOrFail($id);
        
        // Format tanggal dengan lebih baik
        $joinedDate = $customer->created_at ? $customer->created_at->format('d F Y H:i') : '-';
        
        // Proses photo URL
        $photoUrl = null;
        if ($customer->photo && $customer->photo !== 'null' && $customer->photo !== '') {
            // Cek apakah photo sudah berupa path lengkap atau hanya nama file
            if (strpos($customer->photo, 'customer_photos/') === 0) {
                $photoUrl = '/storage/' . $customer->photo;
            } else {
                $photoUrl = '/storage/customer_photos/' . $customer->photo;
            }
        }
        
        return response()->json([
            'id' => $customer->id,
            'name' => $customer->name ?? '-',
            'email' => $customer->email ?? '-',
            'phone' => $customer->phone ?? '-',
            'address' => $customer->address ?? '-',
            'city' => $customer->city ?? '-',
            'photo' => $photoUrl,
            'created_at' => $joinedDate,
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Customer tidak ditemukan: ' . $e->getMessage()
        ], 404);
    }
}

public function managerDetailPaket($id)
{
    $user = Auth::guard('admin')->user();
    $role = $user->role;
    $branchId = $user->branch_id;
    
    // Ambil detail paket berdasarkan branch manager
    $paket = Shipment::with(['originBranch', 'destinationBranch', 'courier', 'pickupCourier', 'trackings'])
        ->where('id', $id)
        ->where(function($q) use ($branchId) {
            $q->where('origin_branch_id', $branchId)
              ->orWhere('destination_branch_id', $branchId);
        })
        ->firstOrFail();
    
    $trackings = $paket->trackings->sortBy('tracked_at');
    
    return view('admin.manager.detail-paket', compact('paket', 'trackings', 'role'));
}

/**
 * Master Data untuk Manager
 */
public function managerMasterData()
{
    $branches = Branch::orderBy('name')->get();
    $provinces = \App\Models\Province::orderBy('name')->get();
    $cities = \App\Models\City::with('province')->orderBy('name')->get();
    $districts = \App\Models\District::with('city')->orderBy('name')->get();
    $rates = \App\Models\Rate::with(['originCity', 'destinationCity'])->orderBy('created_at', 'desc')->get();
    
    return view('admin.manager.master-data', compact('branches', 'provinces', 'cities', 'districts', 'rates'));
}

// Branch CRUD
public function managerStoreBranch(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'city' => 'required|string|max:100',
        'address' => 'required|string',
        'phone' => 'required|string|max:15',
        'code' => 'required|string|max:10|unique:branches',
    ]);
    
    Branch::create($request->all());
    return redirect()->back()->with('success', 'Cabang berhasil ditambahkan');
}

public function managerDeleteBranch($id)
{
    try {
        $branch = Branch::findOrFail($id);
        $branch->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Cabang berhasil dihapus'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

// Province CRUD
public function managerStoreProvince(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100|unique:provinces',
        'code' => 'required|string|max:10|unique:provinces',
        'island' => 'nullable|string|max:50',
    ]);
    
    \App\Models\Province::create([
        'name' => $request->name,
        'code' => $request->code,
        'island' => $request->island,
    ]);
    
    return redirect()->route('admin.manager.master-data')->with('success', 'Provinsi berhasil ditambahkan');
}

public function managerDeleteProvince($id)
{
    $province = \App\Models\Province::findOrFail($id);
    
    // Cek apakah ada city yang terkait
    if ($province->cities()->count() > 0) {
        return response()->json([
            'success' => false, 
            'message' => 'Provinsi tidak dapat dihapus karena masih memiliki kota'
        ], 400);
    }
    
    $province->delete();
    
    return response()->json([
        'success' => true, 
        'message' => 'Provinsi berhasil dihapus'
    ]);
}

// City CRUD
public function managerStoreCity(Request $request)
{
    $request->validate([
        'province_id' => 'required|exists:provinces,id',
        'name' => 'required|string|max:100',
        'type' => 'required|string|max:20',
        'postal_code' => 'nullable|string|max:10',
    ]);
    
    \App\Models\City::create($request->all());
    return redirect()->back()->with('success', 'Kota berhasil ditambahkan');
}

public function managerDeleteCity($id)
{
    try {
        $city = \App\Models\City::findOrFail($id);
        
        // Cek apakah ada district yang terkait
        if ($city->districts()->count() > 0) {
            return response()->json([
                'success' => false, 
                'message' => 'Kota tidak dapat dihapus karena masih memiliki kecamatan'
            ], 400);
        }
        
        $city->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Kota berhasil dihapus'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

// District CRUD
public function managerStoreDistrict(Request $request)
{
    $request->validate([
        'city_id' => 'required|exists:cities,id',
        'name' => 'required|string|max:100',
        'postal_code' => 'nullable|string|max:10',
    ]);
    
    // Ambil ID terakhir + 1
    $lastId = \App\Models\District::max('id') ?? 0;
    
    \App\Models\District::create([
        'id' => $lastId + 1,  // Tambahkan id manual
        'city_id' => $request->city_id,
        'name' => $request->name,
        'postal_code' => $request->postal_code,
    ]);
    
    return redirect()->route('admin.manager.master-data')->with('success', 'Kecamatan berhasil ditambahkan');
}

public function managerDeleteDistrict($id)
{
    try {
        $district = \App\Models\District::findOrFail($id);
        $district->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Kecamatan berhasil dihapus'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

// Rate CRUD
public function managerStoreRate(Request $request)
{
    $request->validate([
        'origin_city' => 'required|string|max:100',
        'destination_city' => 'required|string|max:100',
        'price_per_kg' => 'required|numeric|min:0',
        'estimated_days' => 'required|integer|min:1',
        'service_type' => 'required|string|max:50',
    ]);
    
    \App\Models\Rate::create($request->all());
    return redirect()->back()->with('success', 'Tarif berhasil ditambahkan');
}

public function managerDeleteRate($id)
{
    try {
        $rate = \App\Models\Rate::findOrFail($id);
        $rate->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Tarif berhasil dihapus'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Update Branch
 */
public function managerUpdateBranch(Request $request, $id)
{
    $branch = Branch::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:100',
        'city' => 'required|string|max:100',
        'address' => 'required|string',
        'phone' => 'required|string|max:15',
        'code' => 'required|string|max:10|unique:branches,code,' . $id,
        'is_active' => 'nullable|boolean',
    ]);
    
    $branch->update([
        'name' => $request->name,
        'city' => $request->city,
        'address' => $request->address,
        'phone' => $request->phone,
        'code' => $request->code,
        'is_active' => $request->is_active ? 1 : 0,
    ]);
    
    return redirect()->route('admin.manager.master-data')->with('success', 'Cabang berhasil diupdate');
}

/**
 * Update Province
 */
public function managerUpdateProvince(Request $request, $id)
{
    $province = \App\Models\Province::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:100|unique:provinces,name,' . $id,
        'code' => 'required|string|max:10|unique:provinces,code,' . $id,
        'island' => 'nullable|string|max:50',
    ]);
    
    $province->update([
        'name' => $request->name,
        'code' => $request->code,
        'island' => $request->island,
    ]);
    
    return redirect()->route('admin.manager.master-data')->with('success', 'Provinsi berhasil diupdate');
}

/**
 * Update City
 */
public function managerUpdateCity(Request $request, $id)
{
    $city = \App\Models\City::findOrFail($id);
    
    $request->validate([
        'province_id' => 'required|exists:provinces,id',
        'name' => 'required|string|max:100',
        'type' => 'nullable|string|max:20',
        'postal_code' => 'nullable|string|max:10',
    ]);
    
    $city->update([
        'province_id' => $request->province_id,
        'name' => $request->name,
        'type' => $request->type,
        'postal_code' => $request->postal_code,
    ]);
    
    return redirect()->route('admin.manager.master-data')->with('success', 'Kota berhasil diupdate');
}

/**
 * Update District
 */
public function managerUpdateDistrict(Request $request, $id)
{
    $district = \App\Models\District::findOrFail($id);
    
    $request->validate([
        'city_id' => 'required|exists:cities,id',
        'name' => 'required|string|max:100',
        'postal_code' => 'nullable|string|max:10',
    ]);
    
    $district->update([
        'city_id' => $request->city_id,
        'name' => $request->name,
        'postal_code' => $request->postal_code,
    ]);
    
    return redirect()->route('admin.manager.master-data')->with('success', 'Kecamatan berhasil diupdate');
}

/**
 * Update Rate
 */
public function managerUpdateRate(Request $request, $id)
{
    $rate = \App\Models\Rate::findOrFail($id);
    
    $request->validate([
        'origin_city' => 'required|string|max:100',
        'destination_city' => 'required|string|max:100',
        'price_per_kg' => 'required|numeric|min:0',
        'estimated_days' => 'required|integer|min:1',
        'service_type' => 'required|string|max:50',
        'is_active' => 'nullable|boolean',
    ]);
    
    $rate->update([
        'origin_city' => $request->origin_city,
        'destination_city' => $request->destination_city,
        'price_per_kg' => $request->price_per_kg,
        'estimated_days' => $request->estimated_days,
        'service_type' => $request->service_type,
        'is_active' => $request->is_active ? 1 : 0,
    ]);
    
    return redirect()->route('admin.manager.master-data')->with('success', 'Tarif berhasil diupdate');
}

// AJAX
public function managerGetCitiesByProvince($provinceId)
{
    $cities = \App\Models\City::where('province_id', $provinceId)->orderBy('name')->get();
    return response()->json($cities);
}

public function managerGetDistrictsByCity($cityId)
{
    $districts = \App\Models\District::where('city_id', $cityId)->orderBy('name')->get();
    return response()->json($districts);
}

// Get detail branch
public function managerGetBranch($id)
{
    $branch = Branch::findOrFail($id);
    return response()->json($branch);
}

// Get detail province
public function managerGetProvince($id)
{
    $province = \App\Models\Province::findOrFail($id);
    return response()->json($province);
}

// Get detail city
public function managerGetCity($id)
{
    $city = \App\Models\City::with('province')->findOrFail($id);
    return response()->json($city);
}

// Get detail district
public function managerGetDistrict($id)
{
    $district = \App\Models\District::with('city')->findOrFail($id);
    return response()->json($district);
}

// Get detail rate
public function managerGetRate($id)
{
    $rate = \App\Models\Rate::findOrFail($id);
    return response()->json($rate);
}

// Edit Branch
public function managerEditBranch($id)
{
    $branch = Branch::findOrFail($id);
    return view('admin.manager.edit-branch', compact('branch'));
}

// Edit Province
public function managerEditProvince($id)
{
    $province = \App\Models\Province::findOrFail($id);
    return view('admin.manager.edit-province', compact('province'));
}

// Edit City
public function managerEditCity($id)
{
    $city = \App\Models\City::with('province')->findOrFail($id);
    $provinces = \App\Models\Province::orderBy('name')->get();
    return view('admin.manager.edit-city', compact('city', 'provinces'));
}

// Edit District
public function managerEditDistrict($id)
{
    $district = \App\Models\District::with('city')->findOrFail($id);
    $cities = \App\Models\City::orderBy('name')->get();
    return view('admin.manager.edit-district', compact('district', 'cities'));
}

// Edit Rate
public function managerEditRate($id)
{
    $rate = \App\Models\Rate::findOrFail($id);
    return view('admin.manager.edit-rate', compact('rate'));
}

/**
 * Halaman pesan kontak untuk manager
 */
public function managerMessages()
{
    $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(20);
    return view('admin.manager.message', compact('messages'));
}

/**
 * Get detail message untuk manager
 */
public function managerGetMessage($id)
{
    $message = ContactMessage::findOrFail($id);
    return response()->json($message);
}

/**
 * Mark message as read untuk manager
 */
public function managerMarkMessageRead($id)
{
    $message = ContactMessage::findOrFail($id);
    $message->is_read = true;
    $message->save();
    return response()->json(['success' => true]);
}

/**
 * Delete message untuk manager
 */
public function managerDeleteMessage($id)
{
    ContactMessage::findOrFail($id)->delete();
    return response()->json(['success' => true]);
}
}