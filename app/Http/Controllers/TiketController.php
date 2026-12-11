<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Crypt;

class TiketController extends Controller
{
    public function show($id)
    {
        $riwayat = Booking::findOrFail($id);
        
        // Enkripsi order_id menggunakan algoritma AES-256 bawaan Laravel
        $encryptedQrData = Crypt::encryptString($riwayat->order_id);

        return view('tiket', compact('riwayat', 'encryptedQrData'));
    }
}
