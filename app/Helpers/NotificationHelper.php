<?php

namespace App\Helpers;

use App\Models\Notification;

class NotificationHelper
{
    /**
     * Kirim notifikasi ke customer
     */
    public static function send($customerId, $title, $message, $type, $link = null)
    {
        return Notification::create([
            'customer_id' => $customerId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'is_read' => false,
            'link' => $link,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Kirim notifikasi pesanan baru
     */
    public static function newOrder($customerId, $orderId, $trackingNumber)
    {
        return self::send(
            $customerId,
            'Pesanan Baru Dibuat',
            "Pesanan dengan nomor resi {$trackingNumber} telah berhasil dibuat. Silakan selesaikan pembayaran.",
            'order',
            "/customer/shipment-detail/{$orderId}"
        );
    }

    /**
     * Kirim notifikasi pembayaran berhasil
     */
    public static function paymentSuccess($customerId, $orderId, $trackingNumber)
    {
        return self::send(
            $customerId,
            'Pembayaran Berhasil',
            "Pembayaran untuk resi {$trackingNumber} telah dikonfirmasi. Pesanan akan segera diproses.",
            'payment',
            "/customer/shipment-detail/{$orderId}"
        );
    }

    /**
     * Kirim notifikasi status pengiriman berubah
     */
    public static function statusChanged($customerId, $orderId, $trackingNumber, $oldStatus, $newStatus)
    {
        $statusText = [
            'pending' => 'Menunggu Konfirmasi',
            'picked_up' => 'Paket Dijemput',
            'in_transit' => 'Dalam Perjalanan',
            'arrived_at_branch' => 'Tiba di Cabang',
            'out_for_delivery' => 'Sedang Dikirim',
            'delivered' => 'Pesanan Selesai',
            'cancelled' => 'Dibatalkan'
        ];

        $newStatusText = $statusText[$newStatus] ?? $newStatus;

        return self::send(
            $customerId,
            'Status Pengiriman Diperbarui',
            "Status pengiriman untuk resi {$trackingNumber} telah berubah menjadi: {$newStatusText}",
            'shipment',
            "/customer/shipment-detail/{$orderId}"
        );
    }

    /**
     * Kirim notifikasi pembatalan disetujui
     */
    public static function cancellationApproved($customerId, $orderId, $trackingNumber)
    {
        return self::send(
            $customerId,
            'Pembatalan Disetujui',
            "Pengajuan pembatalan untuk resi {$trackingNumber} telah disetujui. Pesanan telah dibatalkan.",
            'cancellation',
            "/customer/shipment-detail/{$orderId}"
        );
    }

    /**
     * Kirim notifikasi paket sudah sampai
     */
    public static function packageDelivered($customerId, $orderId, $trackingNumber)
    {
        return self::send(
            $customerId,
            'Paket Telah Sampai 🎉',
            "Paket dengan resi {$trackingNumber} telah berhasil sampai tujuan. Terima kasih telah menggunakan layanan kami!",
            'delivered',
            "/customer/shipment-detail/{$orderId}"
        );
    }
}