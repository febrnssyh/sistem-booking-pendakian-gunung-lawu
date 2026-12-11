<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 1. Membuat 2 User Spesifik (Manual)
        User::updateOrCreate(
            ['email' => 'reza@gmail.com'],
        [
            'name' => 'Reza Arap',
            'username' => 'reza_arap',
            'email' => 'reza@gmail.com',
            'password' => Hash::make('11111111'),
            'jenis_kelamin' => 'Laki-laki',
            'no_HP' => '081234567890',
            'role' => 'Pendaki',
            'jenis_identitas' => 'KTP',
            'nomor_ktp' => '1234567890123456',
            'lampiran_ktp' => 'ktp_reza.jpg',
            'tanggal_lahir' => '1995-05-15',
            'tempat_lahir' => 'Jakarta',
            'no_telp_darurat' => '080987654321',
            'berat_badan' => 65,
            'tinggi_badan' => 170,
            'alamat' => 'Jl. Merdeka No. 1, Jakarta Pusat',
        ]);

        User::updateOrCreate(
            ['email' => 'vincent@gmail.com'],
        [
            'name' => 'Vincent Rompis',
            'username' => 'vincentsaja',
            'email' => 'vincent@gmail.com',
            'password' => Hash::make('11111111'),
            'jenis_kelamin' => 'Laki-laki',
            'no_HP' => '081298765432',
            'role' => 'Pendaki',
            'jenis_identitas' => 'SIM',
            'nomor_ktp' => '9876543210987654',
            'lampiran_ktp' => 'sim_vincent.jpg',
            'tanggal_lahir' => '1998-12-10',
            'tempat_lahir' => 'Bandung',
            'no_telp_darurat' => '081234567891',
            'berat_badan' => 55,
            'tinggi_badan' => 160,
            'alamat' => 'Jl. Pahlawan No. 2, Bandung',
        ]);

        
        for ($i = 1; $i <= 50; $i++) {
            $gender = $faker->randomElement(['Laki-laki', 'Perempuan']);
            $name = $faker->name($gender == 'Laki-laki' ? 'male' : 'female');

            User::updateOrCreate(
                ['username' => strtolower(str_replace(' ', '', $name)) . $i],
            [
                'name' => $name,
                'username' => strtolower(str_replace(' ', '', $name)) . $i,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('11111111'),
                'jenis_kelamin' => $gender,
                'no_HP' => '08' . $faker->numerify('##########'),
                'role' => 'Pendaki',
                'jenis_identitas' => 'KTP',
                'nomor_ktp' => $faker->numerify('################'),
                'lampiran_ktp' => 'ktp_dummy.jpg',
                'tanggal_lahir' => $faker->date('Y-m-d', '2005-01-01'),
                'tempat_lahir' => $faker->city,
                'no_telp_darurat' => '08' . $faker->numerify('##########'),
                'berat_badan' => $faker->numberBetween(50, 85),
                'tinggi_badan' => $faker->numberBetween(155, 180),
                'alamat' => $faker->address,
            ]);
        }
    }
}