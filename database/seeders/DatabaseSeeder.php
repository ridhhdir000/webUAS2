<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test Customer
        $customer = User::factory()->create([
            'name' => 'Budi Customer',
            'email' => 'customer@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
        ]);

        // Create test Merchant
        $merchant = User::factory()->create([
            'name' => 'Siti Merchant',
            'email' => 'merchant@example.com',
            'password' => bcrypt('password'),
            'role' => 'merchant',
            'phone' => '08234567890',
            'address' => 'Ruko Hijau No. 5, Jakarta',
        ]);

        // Create test Driver
        $driver = User::factory()->create([
            'name' => 'Joko Driver',
            'email' => 'driver@example.com',
            'password' => bcrypt('password'),
            'role' => 'driver',
            'phone' => '08345678901',
            'address' => 'Kost Pengadegan No. 12, Jakarta',
        ]);

        // Create Restaurant
        $restaurant = \App\Models\Restaurant::create([
            'owner_id' => $merchant->id,
            'name' => 'Nasi Padang Minang Saiyo',
            'address' => 'Jl. Jenderal Sudirman Kav. 21, Jakarta Selatan',
            'description' => 'Menyediakan masakan padang asli lezat dan gurih dengan rendang nomor 1 di Indonesia.',
        ]);

        // Create test Menus for Restaurant 1
        \App\Models\Menu::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Nasi Rendang Daging',
            'description' => 'Nasi hangat dengan rendang daging empuk, sayur nangka, sambal ijo, dan kuah gulai gurih.',
            'price' => 25000,
            'is_available' => true,
        ]);

        \App\Models\Menu::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Nasi Ayam Pop',
            'description' => 'Nasi hangat dengan ayam pop khas Minang yang gurih dipadu sambal merah yang khas.',
            'price' => 23000,
            'is_available' => true,
        ]);

        \App\Models\Menu::create([
            'restaurant_id' => $restaurant->id,
            'name' => 'Es Teh Manis',
            'description' => 'Es teh manis segar pelepas dahaga.',
            'price' => 5000,
            'is_available' => true,
        ]);

        // Create test Ice Cream Merchant
        $iceCreamMerchant = User::factory()->create([
            'name' => 'Agus Gelato',
            'email' => 'icecream@example.com',
            'password' => bcrypt('password'),
            'role' => 'merchant',
            'phone' => '08987654321',
            'address' => 'Mall Paris Van Java Lt. 1, Bandung',
        ]);

        // Create Ice Cream Shop
        $iceCreamShop = \App\Models\Restaurant::create([
            'owner_id' => $iceCreamMerchant->id,
            'name' => 'Kedai Eskrim & Gelato Sweet Joy',
            'address' => 'Mall Paris Van Java Lt. 1, Bandung',
            'description' => 'Menyajikan gelato premium handmade dengan susu murni segar dan 100% buah asli.',
        ]);

        // Create Ice Cream Menus
        \App\Models\Menu::create([
            'restaurant_id' => $iceCreamShop->id,
            'name' => 'Signature Dark Chocolate Gelato',
            'description' => 'Gelato cokelat hitam premium dari kakao lokal pilihan dengan rasa yang kaya dan manis pas.',
            'price' => 28000,
            'is_available' => true,
        ]);

        \App\Models\Menu::create([
            'restaurant_id' => $iceCreamShop->id,
            'name' => 'Strawberry Bliss Waffle Sundae',
            'description' => 'Waffle renyah hangat dengan 2 scoop gelato strawberry, potongan buah segar, dan saus strawberry premium.',
            'price' => 35000,
            'is_available' => true,
        ]);

        \App\Models\Menu::create([
            'restaurant_id' => $iceCreamShop->id,
            'name' => 'Classic Vanilla Bean Scoop',
            'description' => 'Satu scoop gelato rasa vanila klasik dengan ekstrak biji vanila Madagaskar asli.',
            'price' => 20000,
            'is_available' => true,
        ]);
    }
}
