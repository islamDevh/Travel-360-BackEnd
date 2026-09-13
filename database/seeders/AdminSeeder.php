<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name'        => 'مسؤول',
            'last_name'         => 'الإدارة',
            'full_name'         => 'مسؤول الإدارة',
            'email'             => 'admin@admin.com',
            'email_verified_at' => now(),
            'registered_by'     => 'email',
            'password'          => Hash::make('admin@admin.com'),
            'type'              => 'admin',
        ]);
    }
}
