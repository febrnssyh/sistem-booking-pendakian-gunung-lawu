<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->integer('waktu_pendakian')->default(1)->after('tanggal'); // Lama hari
        $table->timestamp('check_in_time')->nullable()->after('status');
        $table->timestamp('check_out_time')->nullable()->after('check_in_time');
    });
}

public function down()
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn(['waktu_pendakian', 'check_in_time', 'check_out_time']);
    });
}
};
