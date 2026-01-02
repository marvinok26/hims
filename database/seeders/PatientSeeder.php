<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = [
            [
                'patient_id' => 'P00001',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'date_of_birth' => '1985-05-15',
                'gender' => 'male',
                'phone_number' => '712345678',
                'country_code' => '+254',
                'email' => 'john.doe@example.com',
                'address' => '123 Kenyatta Avenue, Nairobi',
                'emergency_contact_name' => 'Jane Doe',
                'emergency_contact_phone' => '723456789',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00002',
                'first_name' => 'Mary',
                'last_name' => 'Wanjiku',
                'date_of_birth' => '1992-08-22',
                'gender' => 'female',
                'phone_number' => '734567890',
                'country_code' => '+254',
                'email' => 'mary.wanjiku@example.com',
                'address' => '45 Moi Avenue, Nairobi',
                'emergency_contact_name' => 'Peter Wanjiku',
                'emergency_contact_phone' => '745678901',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00003',
                'first_name' => 'James',
                'last_name' => 'Omondi',
                'date_of_birth' => '1978-03-10',
                'gender' => 'male',
                'phone_number' => '756789012',
                'country_code' => '+254',
                'email' => 'james.omondi@example.com',
                'address' => '78 Uhuru Highway, Nairobi',
                'emergency_contact_name' => 'Grace Omondi',
                'emergency_contact_phone' => '767890123',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00004',
                'first_name' => 'Grace',
                'last_name' => 'Akinyi',
                'date_of_birth' => '1995-11-30',
                'gender' => 'female',
                'phone_number' => '778901234',
                'country_code' => '+254',
                'email' => 'grace.akinyi@example.com',
                'address' => '12 Tom Mboya Street, Nairobi',
                'emergency_contact_name' => 'David Akinyi',
                'emergency_contact_phone' => '789012345',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00005',
                'first_name' => 'David',
                'last_name' => 'Kamau',
                'date_of_birth' => '1988-07-18',
                'gender' => 'male',
                'phone_number' => '790123456',
                'country_code' => '+254',
                'email' => 'david.kamau@example.com',
                'address' => '56 Ngong Road, Nairobi',
                'emergency_contact_name' => 'Sarah Kamau',
                'emergency_contact_phone' => '701234567',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00006',
                'first_name' => 'Sarah',
                'last_name' => 'Muthoni',
                'date_of_birth' => '2000-02-14',
                'gender' => 'female',
                'phone_number' => '712345670',
                'country_code' => '+254',
                'email' => 'sarah.muthoni@example.com',
                'address' => '89 Waiyaki Way, Nairobi',
                'emergency_contact_name' => 'John Muthoni',
                'emergency_contact_phone' => '723456780',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00007',
                'first_name' => 'Peter',
                'last_name' => 'Kariuki',
                'date_of_birth' => '1982-09-05',
                'gender' => 'male',
                'phone_number' => '734567801',
                'country_code' => '+254',
                'email' => 'peter.kariuki@example.com',
                'address' => '23 Langata Road, Nairobi',
                'emergency_contact_name' => 'Lucy Kariuki',
                'emergency_contact_phone' => '745678902',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00008',
                'first_name' => 'Lucy',
                'last_name' => 'Njeri',
                'date_of_birth' => '1990-12-25',
                'gender' => 'female',
                'phone_number' => '756789013',
                'country_code' => '+254',
                'email' => 'lucy.njeri@example.com',
                'address' => '67 Kiambu Road, Nairobi',
                'emergency_contact_name' => 'Michael Njeri',
                'emergency_contact_phone' => '767890124',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00009',
                'first_name' => 'Michael',
                'last_name' => 'Otieno',
                'date_of_birth' => '1975-04-20',
                'gender' => 'male',
                'phone_number' => '778901235',
                'country_code' => '+254',
                'email' => 'michael.otieno@example.com',
                'address' => '34 Thika Road, Nairobi',
                'emergency_contact_name' => 'Ann Otieno',
                'emergency_contact_phone' => '789012346',
                'emergency_contact_country_code' => '+254',
            ],
            [
                'patient_id' => 'P00010',
                'first_name' => 'Ann',
                'last_name' => 'Wambui',
                'date_of_birth' => '1998-06-08',
                'gender' => 'female',
                'phone_number' => '790123457',
                'country_code' => '+254',
                'email' => 'ann.wambui@example.com',
                'address' => '90 Mombasa Road, Nairobi',
                'emergency_contact_name' => 'Joseph Wambui',
                'emergency_contact_phone' => '701234568',
                'emergency_contact_country_code' => '+254',
            ],
        ];

        foreach ($patients as $patient) {
            Patient::create($patient);
        }
    }
}
