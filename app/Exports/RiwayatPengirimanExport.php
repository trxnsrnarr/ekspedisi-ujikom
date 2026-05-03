<?php

namespace App\Exports;

use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RiwayatPengirimanExport implements 
    FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        $courierId = Auth::guard('admin')->id();

        return Shipment::with('trackings')
            ->where('courier_id', $courierId)
            ->where('payment_status', 'paid')
            ->where('status', 'delivered')
            ->get()
            ->map(function ($paket, $index) {

                $delivered = $paket->trackings
                    ->where('status', 'delivered')
                    ->last();

                return [
                    $index + 1,
                    $paket->tracking_number,
                    $paket->receiver_name,
                    $paket->receiver_address,
                    'Delivered',
                    $delivered 
                        ? \Carbon\Carbon::parse($delivered->tracked_at)->format('d/m/Y H:i')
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
            'Penerima',
            'Alamat',
            'Status',
            'Waktu Selesai',
            'Kurir'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [ // HEADER
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'E60012']
                ],
            ],
        ];
    }
}