<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Menu;
use App\Models\MerchantProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        //  akun seeder merchant
        $merchantUser = User::create([
            'name'     => 'Admin Katering Nusantara',
            'email'    => 'katering@demo.com',
            'password' => Hash::make('password'),
            'role'     => 'merchant',
        ]);

        $profile = MerchantProfile::create([
            'user_id'      => $merchantUser->id,
            'company_name' => 'Katering Sehat Nusantara',
            'address'      => 'Jl. Soekarno Hatta No. 45, Lowokwaru',
            'phone'        => '081234567890',
            'description'  => 'Menyediakan paket makan siang kantor higienis, bergizi, dan tepat waktu.',
        ]);

        Menu::create([
            'merchant_id' => $profile->id,
            'name'        => 'Paket Nasi Box Ayam Bakar Madu',
            'category'    => 'Nasi Box',
            'description' => 'Nasi putih pulen, ayam bakar madu, lalapan, sambal terasi, dan buah potong.',
            'price'       => 25000,
            'image'       => 'menus/sample-ayam.jpg',
        ]);

        Menu::create([
            'merchant_id' => $profile->id,
            'name'        => 'Paket Bento Sehat Low-Calorie',
            'category'    => 'Paket Diet',
            'description' => 'Nasi merah organik, dada ayam panggang herb, tumis brokoli, dan edamame.',
            'price'       => 32000,
            'image'       => 'menus/sample-bento.jpg',
        ]);

        // akun seeder kantor
        User::create([
            'name'     => 'GA PT Maju Bersama',
            'email'    => 'kantor@demo.com',
            'password' => Hash::make('password'),
            'role'     => 'customer',
        ]);
    }
}
