<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Creating Admin User
        $admin = User::create([
            'name' => 'Mengseu Sork',
            'email' => 'mengseu@ngoforum.org.kh',
            'password' => Hash::make('12345678'),
            'department_id' => null,
        ]);
        $admin->assignRole('Admin');
    }
}
