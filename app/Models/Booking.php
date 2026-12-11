<?php

// app/Models/Booking.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
    'order_id', 
    'user_id', 
    'tanggal', 
    'waktu_pendakian',
    'jumlah_orang',
    'nama_ketua',    
    'nik_ketua',     
    'telp_ketua',    
    'telp_darurat',  
    'email_ketua',   
    'nama_pendaki',
    'nik_pendaki',
    'telp_pendaki',
    'tempat_tanggal_lahir_pendaki',
    'jenis_kelamin_pendaki',
    'alamat',
    'total_harga',
    'status',
    'payment_status',
    'check_in_time',   // Tambahan baru
    'check_out_time',  // Tambahan baru        
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

