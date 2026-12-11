<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom username yang menyebabkan error
            $table->string('username')->unique()->after('name')->nullable();
            
            // Menambahkan kolom lainnya sesuai form referensi
            $table->string('jenis_identitas')->after('username')->nullable();
            $table->string('nomor_ktp')->unique()->after('jenis_identitas')->nullable();
            $table->string('lampiran_ktp')->after('nomor_ktp')->nullable();
            $table->date('tanggal_lahir')->after('lampiran_ktp')->nullable();
            $table->string('no_telp_darurat')->after('no_HP')->nullable();
            $table->integer('berat_badan')->after('no_telp_darurat')->nullable();
            $table->integer('tinggi_badan')->after('berat_badan')->nullable();
            $table->text('alamat')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username', 'jenis_identitas', 'nomor_ktp', 'lampiran_ktp', 
                'tanggal_lahir', 'no_telp_darurat', 'berat_badan', 
                'tinggi_badan', 'alamat'
            ]);
        });
    }

    
};
