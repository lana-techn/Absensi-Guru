<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->delete();

        User::create([
            "name" => "Admin",
            "full_name" => "Admin Fullname",
            "jenis_kelamin" => "L",
            "alamat" => "Cikarang",
            "no_hp" => "08232437",
            "email" => "admin@gmail.com",
            "password" => Hash::make("password"),
            "role" => "ADMIN"
        ]);

        User::create([
            "name" => "Fajar",
            "full_name" => "Fajar Sidik Prasetio",
            "jenis_kelamin" => "L",
            "alamat" => "Cikarang",
            "no_hp" => "08232437",
            "email" => "fajar@gmail.com",
            "password" => Hash::make("password"),
            "role" => "USER"
        ]);
    }
}
