<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;

class ShipmentExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithCustomStartCell, WithEvents
{
    protected $shipments;
    protected $fromDate;
    protected $toDate;
    
    public function __construct($shipments, $fromDate = null, $toDate = null)
    {
        $this->shipments = $shipments;
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
    }
    
    public function collection()
    {
        return $this->shipments;
    }
    
    public function title(): string
    {
        return 'Laporan Pengiriman';
    }
    
    public function startCell(): string
    {
        return 'A4';
    }
    
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Judul Laporan
                $dateRange = '';
                if ($this->fromDate && $this->toDate) {
                    $dateRange = date('d/m/Y', strtotime($this->fromDate)) . ' s/d ' . date('d/m/Y', strtotime($this->toDate));
                } elseif ($this->fromDate) {
                    $dateRange = 'Mulai ' . date('d/m/Y', strtotime($this->fromDate));
                } elseif ($this->toDate) {
                    $dateRange = 'Sampai ' . date('d/m/Y', strtotime($this->toDate));
                } else {
                    $dateRange = 'Semua Data';
                }
                
                // Header Judul
                $sheet->setCellValue('A1', 'LAPORAN EKSPEDISI');
                $sheet->setCellValue('A2', 'Periode: ' . $dateRange);
                $sheet->setCellValue('A3', 'Tanggal Cetak: ' . date('d/m/Y H:i:s'));
                
                // Style Judul
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'E60012']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);
                
                $sheet->getStyle('A2:A3')->applyFromArray([
                    'font' => ['size' => 10],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);
                
                // Merge judul
                $sheet->mergeCells('A1:T1');
                $sheet->mergeCells('A2:T2');
                $sheet->mergeCells('A3:T3');
            },
        ];
    }
    
    public function headings(): array
    {
        return [
            'NO',
            'NO. RESI',
            'TANGGAL ORDER',
            'STATUS',
            // Pengirim
            'NAMA PENGIRIM',
            'TELP PENGIRIM',
            'ALAMAT PENGIRIM',
            'PROVINSI PENGIRIM',
            'KOTA PENGIRIM',
            // Penerima
            'NAMA PENERIMA',
            'TELP PENERIMA',
            'ALAMAT PENERIMA',
            'PROVINSI PENERIMA',
            'KOTA PENERIMA',
            // Rute & Cabang
            'RUTE ASAL',
            'RUTE TUJUAN',
            'CABANG ASAL',
            'CABANG TUJUAN',
            // Jenis Pengiriman
            'TIPE PENGAMBILAN',
            'TIPE PENGANTARAN',
            // Kurir
            'KURIR PENJEMPUTAN',
            'KURIR PENGIRIMAN',
            // Detail Barang
            'NAMA BARANG',
            'KATEGORI',
            'BERAT (KG)',
            'QTY',
            // Pembayaran
            'TOTAL HARGA',
            'METODE PEMBAYARAN',
            'STATUS BAYAR',
            'TANGGAL BAYAR',
            // Tambahan
            'CATATAN',
        ];
    }
    
    public function map($shipment): array
    {
        static $rowNumber = 0;
        $rowNumber++;
        
        $statusMap = [
            'pending' => 'Menunggu',
            'picked_up' => 'Dijemput',
            'in_transit' => 'Dalam Perjalanan',
            'arrived_at_branch' => 'Tiba di Cabang',
            'out_for_delivery' => 'Sedang Dikirim',
            'delivered' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'expired' => 'Kadaluarsa',
            'cancel_request' => 'Pengajuan Batal',
        ];
        
        $paymentStatusMap = [
            'paid' => 'Lunas',
            'unpaid' => 'Belum Bayar',
            'expired' => 'Kadaluarsa',
        ];
        
        $deliveryTypeMap = [
            'pickup' => 'Penjemputan (Dijemput Kurir)',
            'dropoff' => 'Dropoff (Diantar ke Cabang)',
        ];
        
        $receiverOptionMap = [
            'delivery' => 'Diantar ke Rumah',
            'pickup_branch' => 'Ambil di Cabang',
        ];
        
        // Format tanggal dengan aman
        $createdAt = '-';
        if ($shipment->created_at) {
            try {
                $createdAt = \Carbon\Carbon::parse($shipment->created_at)->format('d/m/Y H:i');
            } catch (\Exception $e) {
                $createdAt = '-';
            }
        }
        
        $paidAt = '-';
        if ($shipment->paid_at) {
            try {
                $paidAt = \Carbon\Carbon::parse($shipment->paid_at)->format('d/m/Y H:i');
            } catch (\Exception $e) {
                $paidAt = '-';
            }
        }
        
        return [
            $rowNumber,
            $shipment->tracking_number ?? '-',
            $createdAt,
            $statusMap[$shipment->status] ?? $shipment->status ?? '-',
            // Pengirim
            $shipment->sender_name ?? '-',
            $shipment->sender_phone ?? '-',
            $shipment->sender_address ?? '-',
            $shipment->senderProvince->name ?? '-',
            $shipment->senderCity->name ?? '-',
            // Penerima
            $shipment->receiver_name ?? '-',
            $shipment->receiver_phone ?? '-',
            $shipment->receiver_address ?? '-',
            $shipment->receiverProvince->name ?? '-',
            $shipment->receiverCity->name ?? '-',
            // Rute
            $shipment->originBranch->city ?? '-',
            $shipment->destinationBranch->city ?? '-',
            $shipment->originBranch->name ?? '-',
            $shipment->destinationBranch->name ?? '-',
            // Jenis Pengiriman
            $deliveryTypeMap[$shipment->delivery_type] ?? $shipment->delivery_type ?? '-',
            $receiverOptionMap[$shipment->receiver_delivery_option] ?? $shipment->receiver_delivery_option ?? '-',
            // Kurir
            $shipment->pickupCourier->name ?? '-',
            $shipment->courier->name ?? '-',
            // Detail Barang
            $shipment->item_name ?? '-',
            $shipment->item_category ?? '-',
            $shipment->total_weight ?? 0,
            $shipment->quantity ?? 1,
            // Pembayaran
            'Rp ' . number_format($shipment->total_price ?? 0, 0, ',', '.'),
            ucfirst($shipment->payment_method ?? '-'),
            $paymentStatusMap[$shipment->payment_status] ?? $shipment->payment_status ?? '-',
            $paidAt,
            // Catatan
            $shipment->notes ?? '-',
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        // Style untuk header (baris 4)
        $sheet->getStyle('A4:AE4')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 10,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E60012'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);
        
        // Style untuk semua cell data
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle('A4:AE' . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);
        
        // Style untuk kolom Nomor (tengah)
        $sheet->getStyle('A5:A' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Style untuk kolom Status (tengah)
        $sheet->getStyle('D5:D' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Style untuk kolom Berat (tengah)
        $sheet->getStyle('Y5:Y' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Style untuk kolom QTY (tengah)
        $sheet->getStyle('Z5:Z' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Style untuk kolom Total Harga (kanan)
        $sheet->getStyle('AA5:AA' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        
        // Style untuk kolom Status Bayar (tengah)
        $sheet->getStyle('AC5:AC' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Warna baris bergantian (zebra striping)
        for ($i = 5; $i <= $highestRow; $i++) {
            if ($i % 2 == 0) {
                $sheet->getStyle('A' . $i . ':AE' . $i)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F9F9F9'],
                    ],
                ]);
            }
        }
        
        // Tinggi baris header
        $sheet->getRowDimension(4)->setRowHeight(30);
        
        return [];
    }
    
    public function columnWidths(): array
    {
        return [
            'A' => 5,   // NO
            'B' => 18,  // NO. RESI
            'C' => 16,  // TANGGAL ORDER
            'D' => 15,  // STATUS
            'E' => 25,  // NAMA PENGIRIM
            'F' => 15,  // TELP PENGIRIM
            'G' => 35,  // ALAMAT PENGIRIM
            'H' => 20,  // PROVINSI PENGIRIM
            'I' => 20,  // KOTA PENGIRIM
            'J' => 25,  // NAMA PENERIMA
            'K' => 15,  // TELP PENERIMA
            'L' => 35,  // ALAMAT PENERIMA
            'M' => 20,  // PROVINSI PENERIMA
            'N' => 20,  // KOTA PENERIMA
            'O' => 20,  // RUTE ASAL
            'P' => 20,  // RUTE TUJUAN
            'Q' => 25,  // CABANG ASAL
            'R' => 25,  // CABANG TUJUAN
            'S' => 25,  // TIPE PENGAMBILAN
            'T' => 20,  // TIPE PENGANTARAN
            'U' => 20,  // KURIR PENJEMPUTAN
            'V' => 20,  // KURIR PENGIRIMAN
            'W' => 25,  // NAMA BARANG
            'X' => 15,  // KATEGORI
            'Y' => 10,  // BERAT
            'Z' => 8,   // QTY
            'AA' => 18, // TOTAL HARGA
            'AB' => 18, // METODE PEMBAYARAN
            'AC' => 15, // STATUS BAYAR
            'AD' => 16, // TANGGAL BAYAR
            'AE' => 30, // CATATAN
        ];
    }
    
    // Helper untuk relasi yang mungkin belum ada di model
    // Jika model Shipment belum memiliki relasi ini, tambahkan di model Shipment
}