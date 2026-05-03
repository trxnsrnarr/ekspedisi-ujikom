<?php
// app/Http/Controllers/Admin/ShipmentController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with(['sender', 'receiver', 'originBranch', 'destinationBranch', 'courier']);
        
        if ($request->search) {
            $query->where('tracking_number', 'like', '%' . $request->search . '%');
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $shipments = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $statuses = ['pending', 'picked_up', 'in_transit', 'arrived_at_branch', 'out_for_delivery', 'delivered', 'cancelled'];
        
        return view('admin.shipments.index', compact('shipments', 'statuses'));
    }

    public function show($id)
    {
        $shipment = Shipment::with([
            'sender', 'receiver', 'originBranch', 'destinationBranch',
            'courier', 'vehicle', 'rate', 'items', 'payment', 'trackings'
        ])->findOrFail($id);
        
        $couriers = User::where('role', 'courier')->where('is_active', true)->get();
        $vehicles = Vehicle::where('is_active', true)->get();
        
        return view('admin.shipments.show', compact('shipment', 'couriers', 'vehicles'));
    }

    public function updateStatus(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:picked_up,in_transit,arrived_at_branch,out_for_delivery,delivered,cancelled',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
        ]);
        
        $shipment->updateStatus(
            $request->status,
            $request->location,
            $request->description
        );
        
        return redirect()->back()->with('success', 'Status pengiriman berhasil diperbarui');

        \App\Models\Notification::create([
        'customer_id' => $shipment->sender_id,
        'title' => 'Status Pengiriman Berubah',
        'message' => 'Pengiriman dengan nomor resi ' . $shipment->tracking_number . ' sekarang: ' . ucfirst(str_replace('_', ' ', $status)),
        'type' => 'shipment',
        'is_read' => false,
        'link' => route('customer.shipment.detail', $shipment->id)
    ]);
    }

    public function assignCourier(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);
        
        $request->validate([
            'courier_id' => 'required|exists:users,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
        ]);
        
        $shipment->update([
            'courier_id' => $request->courier_id,
            'vehicle_id' => $request->vehicle_id,
        ]);
        
        return redirect()->back()->with('success', 'Kurir berhasil ditugaskan');
    }

    public function print($id)
    {
        $shipment = Shipment::with(['sender', 'receiver', 'originBranch', 'destinationBranch', 'items'])
                            ->findOrFail($id);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.shipments.print', compact('shipment'));
        
        return $pdf->download('resi-' . $shipment->tracking_number . '.pdf');
    }
}