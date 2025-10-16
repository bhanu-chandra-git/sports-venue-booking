<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@sportsbooking.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+91 9999999999',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'address' => '123 Admin Street',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400001',
            'is_active' => true,
            'email_verified_at' => now()
        ]);

        // Create sample users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '+91 9876543210',
                'date_of_birth' => '1995-05-15',
                'gender' => 'male',
                'address' => '456 User Lane',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'postal_code' => '400002',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '+91 9876543211',
                'date_of_birth' => '1992-08-20',
                'gender' => 'female',
                'address' => '789 Player Road',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'postal_code' => '110001',
                'is_active' => true,
                'email_verified_at' => now()
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '+91 9876543212',
                'date_of_birth' => '1988-12-10',
                'gender' => 'male',
                'address' => '321 Sports Avenue',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'postal_code' => '411001',
                'is_active' => true,
                'email_verified_at' => now()
            ]
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }
    }
}
