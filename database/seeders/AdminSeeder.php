<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin; 
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat akun di tabel 'admins'
        Admin::create([
            'name' => 'Admin Gunung Lawu Via Cemoro Kandang',
            'email' => 'admincemorokandang@gmail.com',
            'password' => Hash::make('admin123'),
        ]);
    }
}