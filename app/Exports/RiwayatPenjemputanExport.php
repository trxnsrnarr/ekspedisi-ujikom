<?php

namespace App\Exports;

use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RiwayatPenjemputanExport implements 
    FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        $courierId = Auth::guard('admin')->id();

        return Shipment::with('trackings')
            ->where('pickup_by_courier_id', $courierId)
            ->where('payment_status', 'paid')
            ->get()
            ->filter(function ($paket) {
                return $paket->trackings
                    ->where('status', 'picked_up')
                    ->count() >= 3;
            })
            ->values()
            ->map(function ($paket, $index) {

                $lastPickup = $paket->trackings
                    ->where('status', 'picked_up')
                    ->last();

                return [
                    $index + 1,
                    $paket->tracking_number,
                    $paket->sender_name,
                    $paket->sender_address,
                    'Selesai Penjemputan',
                    $lastPickup 
                        ? \Carbon\Carbon::parse($lastPickup->tracked_at)->format('d/m/Y H:i')
                        : '-',
                    Auth::guard('admin')->user()->name
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No',
            'No Resi',
            'Pengirim',
            'Alamat',
            'Status',
            'Waktu Jemput',
            'Kurir'
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            // Header baris pertama
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '28A745'] // hijau
                ],
            ],
        ];
    }
}