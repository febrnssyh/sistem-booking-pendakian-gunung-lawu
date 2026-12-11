<?php

// app/Http/Controllers/MidtransController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Midtrans\Notification;
use Midtrans\Config;
use Midtrans\Transaction;


class MidtransController extends Controller
{
    public function callback(Request $request)
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.isProduction');

        try {
            $notification = new Notification();

            $transaction = $notification->transaction_status;
            $type = $notification->payment_type;
            $order_id = $notification->order_id;
            $fraud = $notification->fraud_status;

            // Format baru: ORDER-{user_id}-{timestamp}
            // Kita butuh mengambil data booking berdasarkan order_id dari Midtrans
            // Karena kita butuh record booking yang spesifik, lebih aman cari berdasarkan order_id langsung:
            $booking = Booking::where('order_id', $order_id)->first();

            // booking query is already done above

            if (!$booking) {
                return response()->json(['message' => 'Booking not found'], 404);
            }

            // Update status berdasarkan status dari Midtrans
            if ($transaction == 'capture' || $transaction == 'settlement') {
                $booking->status = 'Sudah Dibayar';
            } elseif ($transaction == 'pending') {
                $booking->status = 'Menunggu Pembayaran';
            } elseif (in_array($transaction, ['cancel', 'deny', 'expire'])) {
                $booking->status = 'Dibatalkan';
            }

            $booking->save();

            return response()->json(['message' => 'Callback handled'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    public function getStatus($orderId)
    {
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = false;

        try {
            $status = Transaction::status($orderId);
            return $status;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
