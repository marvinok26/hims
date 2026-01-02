<?php

namespace Database\Seeders;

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
        $users = [
            // Receptionists
            [
                'name' => 'Jane Wanjiru',
                'email' => 'receptionist@hms.com',
                'password' => Hash::make('password'),
                'role' => 'receptionist',
            ],
            [
                'name' => 'Alice Nyambura',
                'email' => 'alice.reception@hms.com',
                'password' => Hash::make('password'),
                'role' => 'receptionist',
            ],
            [
                'name' => 'Betty Achieng',
                'email' => 'betty.reception@hms.com',
                'password' => Hash::make('password'),
                'role' => 'receptionist',
            ],

            // Nurses
            [
                'name' => 'Nancy Wangari',
                'email' => 'nurse@hms.com',
                'password' => Hash::make('password'),
                'role' => 'nurse',
            ],
            [
                'name' => 'Rose Chemutai',
                'email' => 'rose.nurse@hms.com',
                'password' => Hash::make('password'),
                'role' => 'nurse',
            ],
            [
                'name' => 'Faith Akinyi',
                'email' => 'faith.nurse@hms.com',
                'password' => Hash::make('password'),
                'role' => 'nurse',
            ],

            // Doctors
            [
                'name' => 'Dr. John Mwangi',
                'email' => 'doctor@hms.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
            ],
            [
                'name' => 'Dr. Sarah Njeri',
                'email' => 'sarah.doctor@hms.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
            ],
            [
                'name' => 'Dr. David Kipchoge',
                'email' => 'david.doctor@hms.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
            ],

            // Pharmacists
            [
                'name' => 'Peter Kamau',
                'email' => 'pharmacist@hms.com',
                'password' => Hash::make('password'),
                'role' => 'pharmacist',
            ],
            [
                'name' => 'Lucy Wambui',
                'email' => 'lucy.pharmacist@hms.com',
                'password' => Hash::make('password'),
                'role' => 'pharmacist',
            ],

            // Lab Technicians
            [
                'name' => 'James Odhiambo',
                'email' => 'lab@hms.com',
                'password' => Hash::make('password'),
                'role' => 'lab_technician',
            ],
            [
                'name' => 'Mary Chebet',
                'email' => 'mary.lab@hms.com',
                'password' => Hash::make('password'),
                'role' => 'lab_technician',
            ],

            // Admins
            [
                'name' => 'Admin User',
                'email' => 'admin@hms.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'Joseph Mutua',
                'email' => 'joseph.admin@hms.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
