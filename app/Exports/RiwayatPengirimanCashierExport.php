<?php

namespace App\Exports;

use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RiwayatPengirimanCashierExport implements 
    FromCollection, 
    WithHeadings, 
    ShouldAutoSize, 
    WithStyles,
    WithMapping
{
    protected $branchId;
    
    public function __construct($branchId)
    {
        $this->branchId = $branchId;
    }
    
    public function collection()
    {
        return Shipment::with(['originBranch', 'destinationBranch', 'trackings'])
            ->where('payment_status', 'paid')
            ->where('origin_branch_id', $this->branchId)
            ->orderBy('paid_at', 'desc')
            ->get();
    }
    
    public function headings(): array
    {
        return [
            'No',
            'Tanggal Bayar',
            'No. Resi',
            'Pengirim',
            'Telepon Pengirim',
            'Penerima',
            'Telepon Penerima',
            'Alamat Penerima',
            'Kota Tujuan',
            'Total',
            'Metode Pembayaran',
            'Status Pengiriman',
            'Waktu Selesai'
        ];
    }
    
    public function map($order): array
    {
        static $no = 1;
        
        // Cari tracking terakhir (delivered)
        $deliveredTracking = $order->trackings
            ->where('status', 'delivered')
            ->last();
        
        $waktuSelesai = $deliveredTracking 
            ? \Carbon\Carbon::parse($deliveredTracking->tracked_at)->format('d/m/Y H:i')
            : ($order->actual_delivery_date ? \Carbon\Carbon::parse($order->actual_delivery_date)->format('d/m/Y H:i') : '-');
        
        return [
            $no++,
            $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y H:i') : '-',
            $order->tracking_number,
            $order->sender_name,
            $order->sender_phone,
            $order->receiver_name,
            $order->receiver_phone,
            $order->receiver_address,
            $order->destinationBranch->city ?? '-',
            'Rp ' . number_format($order->total_price, 0, ',', '.'),
            $this->getPaymentMethodText($order->payment_method),
            $this->getStatusText($order->status),
            $waktuSelesai,
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        // Styling untuk header
        $sheet->getStyle('A1:M1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => 'E60012'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);
        
        // Border untuk semua data
        $sheet->getStyle('A1:M' . $sheet->getHighestRow())->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => 'thin',
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
        ]);
        
        // Alignment untuk kolom tertentu
        $sheet->getStyle('A')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('B')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('C')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('I')->getAlignment()->setHorizontal('left');
        $sheet->getStyle('J')->getAlignment()->setHorizontal('right');
        
        // Set lebar kolom
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(25);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(25);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(40);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(18);
        $sheet->getColumnDimension('K')->setWidth(18);
        $sheet->getColumnDimension('L')->setWidth(20);
        $sheet->getColumnDimension('M')->setWidth(18);
        
        // Set row height untuk header
        $sheet->getRowDimension(1)->setRowHeight(20);
        
        return $sheet;
    }
    
    private function getStatusText($status)
    {
        $statusMap = [
            'pending' => 'Menunggu Konfirmasi',
            'picked_up' => 'Paket Dijemput',
            'in_transit' => 'Dalam Perjalanan',
            'arrived_at_branch' => 'Tiba di Cabang',
            'out_for_delivery' => 'Sedang Dikirim',
            'delivered' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        return $statusMap[$status] ?? $status;
    }
    
    private function getPaymentMethodText($method)
    {
        $methodMap = [
            'cash' => 'Tunai',
            'transfer' => 'Transfer Bank',
            'e-wallet' => 'E-Wallet',
        ];
        return $methodMap[$method] ?? $method;
    }
}