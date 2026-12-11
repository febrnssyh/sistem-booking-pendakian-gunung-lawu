<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->text('nik_pendaki')->nullable()->after('nama_pendaki');
            $table->text('telp_pendaki')->nullable()->after('nik_pendaki');
            $table->text('tempat_tanggal_lahir_pendaki')->nullable()->after('telp_pendaki');
            $table->text('jenis_kelamin_pendaki')->nullable()->after('tempat_tanggal_lahir_pendaki');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'nik_pendaki',
                'telp_pendaki',
                'tempat_tanggal_lahir_pendaki',
                'jenis_kelamin_pendaki'
            ]);
        });
    }
};
