<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\Role;
use App\Models\User;
use App\Models\Room;
use App\Models\RoomType;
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
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $cashierRole = Role::firstOrCreate(['name' => 'kasir']);

        User::updateOrCreate(
            ['email' => 'admin@hotelku.test'],
            [
                'username' => 'admin',
                'full_name' => 'Admin Hotelku',
                'password_hash' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'phone' => '0800000000',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@hotelku.test'],
            [
                'username' => 'pelanggan',
                'full_name' => 'Pelanggan Demo',
                'password_hash' => Hash::make('password'),
                'role_id' => $customerRole->id,
                'phone' => '08123456789',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@hotelku.test'],
            [
                'username' => 'kasir',
                'full_name' => 'Kasir Front Desk',
                'password_hash' => Hash::make('password'),
                'role_id' => $cashierRole->id,
                'phone' => '0822334455',
            ]
        );

        $hotelA = Hotel::firstOrCreate(
            ['name' => 'Hotel Mawar'],
            [
                'address' => 'Jl. Mawar No.1',
                'city' => 'Jakarta',
                'phone' => '021-111222',
                'description' => 'Hotel bisnis dengan akses mudah ke pusat kota.',
            ]
        );

        $hotelB = Hotel::firstOrCreate(
            ['name' => 'Hotel Melati'],
            [
                'address' => 'Jl. Melati No.5',
                'city' => 'Bandung',
                'phone' => '022-333444',
                'description' => 'Pilihan keluarga dengan suasana asri.',
            ]
        );

        $deluxe = RoomType::firstOrCreate(
            ['hotel_id' => $hotelA->id, 'name' => 'Deluxe'],
            [
                'capacity' => 2,
                'base_price' => 750000,
                'description' => 'Kamar nyaman untuk dua orang.',
            ]
        );

        $suite = RoomType::firstOrCreate(
            ['hotel_id' => $hotelA->id, 'name' => 'Suite'],
            [
                'capacity' => 3,
                'base_price' => 1200000,
                'description' => 'Kamar luas dengan ruang tamu.',
            ]
        );

        $standard = RoomType::firstOrCreate(
            ['hotel_id' => $hotelB->id, 'name' => 'Standard'],
            [
                'capacity' => 2,
                'base_price' => 550000,
                'description' => 'Pilihan hemat dengan fasilitas lengkap.',
            ]
        );

        Room::firstOrCreate(
            ['hotel_id' => $hotelA->id, 'room_type_id' => $deluxe->id, 'room_number' => '101'],
            ['status' => 'available']
        );
        Room::firstOrCreate(
            ['hotel_id' => $hotelA->id, 'room_type_id' => $suite->id, 'room_number' => '201'],
            ['status' => 'available']
        );
        Room::firstOrCreate(
            ['hotel_id' => $hotelB->id, 'room_type_id' => $standard->id, 'room_number' => '301'],
            ['status' => 'available']
        );
    }
}
