<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique(); // Tambahkan ini untuk Midtrans
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('tanggal');
            $table->integer('jumlah_orang');
            $table->string('nama_ketua');
            $table->string('nik_ketua');
            $table->string('telp_ketua');
            $table->string('telp_darurat');
            $table->string('email_ketua');
            $table->text('nama_pendaki'); // Gunakan text karena bisa panjang
            $table->text('alamat');       // Gunakan text
            $table->integer('total_harga');
            $table->string('status')->default('Pending');
            $table->string('payment_status')->nullable(); // Untuk status Midtrans
            $table->string('snap_token')->nullable();     // Untuk menyimpan token pembayaran
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

