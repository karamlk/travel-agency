<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        $admin->roles()->syncWithoutDetaching(
            Role::where('name', 'admin')->firstOrFail()->id
        );

        // Create Customer
        $customer = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer User',
                'password' => Hash::make('password'),
            ]
        );

        $customer->roles()->syncWithoutDetaching(
            Role::where('name', 'customer')->firstOrFail()->id
        );

        // Create Customer 1
        $customer1 = User::firstOrCreate(
            ['email' => 'customer1@example.com'],
            [
                'name' => 'Customer User1',
                'password' => Hash::make('password'),
            ]
        );

        $customer1->roles()->syncWithoutDetaching(
            Role::where('name', 'customer')->firstOrFail()->id
        );
        $customer1->roles()->attach(Role::where('name', 'customer')->first()->id);
    }
}
