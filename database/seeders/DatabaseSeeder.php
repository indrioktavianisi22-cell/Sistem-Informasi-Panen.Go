<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesSeeder::class);
        $user=User::create([
            'name'=>'sunasa',
            'email'=>'sunasa@gmail.com',
            'password'=>Hash::make("1234")
        ]);
        $user->assignRole('Admin');
    }
}
