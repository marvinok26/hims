<?php

namespace Database\Seeders;

use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $visits = [
            // Patient 1 - John Doe
            [
                'visit_id' => 'V00001',
                'patient_id' => 1,
                'visit_date' => Carbon::today()->subDays(10)->setTime(9, 30),
                'payment_mode' => 'cash',
                'amount_paid' => 1500.00,
                'status' => 'completed',
                'notes' => 'Regular checkup',
            ],
            [
                'visit_id' => 'V00002',
                'patient_id' => 1,
                'visit_date' => Carbon::today()->setTime(10, 15),
                'payment_mode' => 'mpesa',
                'amount_paid' => 2000.00,
                'status' => 'pending',
                'notes' => 'Follow-up visit',
            ],
            // Patient 2 - Mary Wanjiku
            [
                'visit_id' => 'V00003',
                'patient_id' => 2,
                'visit_date' => Carbon::today()->subDays(5)->setTime(11, 0),
                'payment_mode' => 'insurance',
                'insurance_provider' => 'NHIF',
                'insurance_number' => 'NHIF123456',
                'insurance_member_name' => 'Mary Wanjiku',
                'amount_paid' => 0.00,
                'status' => 'completed',
                'notes' => 'Covered by insurance',
            ],
            // Patient 3 - James Omondi
            [
                'visit_id' => 'V00004',
                'patient_id' => 3,
                'visit_date' => Carbon::today()->subDays(3)->setTime(14, 30),
                'payment_mode' => 'cash',
                'amount_paid' => 3000.00,
                'status' => 'completed',
                'notes' => 'Emergency visit',
            ],
            [
                'visit_id' => 'V00005',
                'patient_id' => 3,
                'visit_date' => Carbon::today()->setTime(11, 45),
                'payment_mode' => 'cash',
                'amount_paid' => 2500.00,
                'status' => 'in_progress',
                'notes' => 'Follow-up for emergency',
            ],
            // Patient 4 - Grace Akinyi
            [
                'visit_id' => 'V00006',
                'patient_id' => 4,
                'visit_date' => Carbon::today()->subDays(7)->setTime(8, 0),
                'payment_mode' => 'insurance',
                'insurance_provider' => 'AAR Insurance',
                'insurance_number' => 'AAR789012',
                'insurance_member_name' => 'Grace Akinyi',
                'amount_paid' => 500.00,
                'status' => 'completed',
                'notes' => 'Partial insurance coverage',
            ],
            // Patient 5 - David Kamau
            [
                'visit_id' => 'V00007',
                'patient_id' => 5,
                'visit_date' => Carbon::today()->setTime(13, 0),
                'payment_mode' => 'mpesa',
                'amount_paid' => 1800.00,
                'status' => 'pending',
                'notes' => 'Routine examination',
            ],
            // Patient 6 - Sarah Muthoni
            [
                'visit_id' => 'V00008',
                'patient_id' => 6,
                'visit_date' => Carbon::today()->subDays(2)->setTime(10, 30),
                'payment_mode' => 'cash',
                'amount_paid' => 2200.00,
                'status' => 'completed',
                'notes' => 'Vaccination',
            ],
            // Patient 7 - Peter Kariuki
            [
                'visit_id' => 'V00009',
                'patient_id' => 7,
                'visit_date' => Carbon::today()->subDays(15)->setTime(15, 0),
                'payment_mode' => 'insurance',
                'insurance_provider' => 'Jubilee Insurance',
                'insurance_number' => 'JUB345678',
                'insurance_member_name' => 'Peter Kariuki',
                'amount_paid' => 0.00,
                'status' => 'completed',
                'notes' => 'Annual checkup',
            ],
            [
                'visit_id' => 'V00010',
                'patient_id' => 7,
                'visit_date' => Carbon::today()->setTime(14, 0),
                'payment_mode' => 'cash',
                'amount_paid' => 1500.00,
                'status' => 'pending',
                'notes' => 'Lab results review',
            ],
            // Patient 8 - Lucy Njeri
            [
                'visit_id' => 'V00011',
                'patient_id' => 8,
                'visit_date' => Carbon::today()->subDays(1)->setTime(9, 0),
                'payment_mode' => 'mpesa',
                'amount_paid' => 3500.00,
                'status' => 'in_progress',
                'notes' => 'Comprehensive exam',
            ],
            // Patient 9 - Michael Otieno
            [
                'visit_id' => 'V00012',
                'patient_id' => 9,
                'visit_date' => Carbon::today()->subDays(20)->setTime(11, 30),
                'payment_mode' => 'cash',
                'amount_paid' => 2000.00,
                'status' => 'completed',
                'notes' => 'Consultation',
            ],
            // Patient 10 - Ann Wambui
            [
                'visit_id' => 'V00013',
                'patient_id' => 10,
                'visit_date' => Carbon::today()->setTime(15, 30),
                'payment_mode' => 'insurance',
                'insurance_provider' => 'Madison Insurance',
                'insurance_number' => 'MAD901234',
                'insurance_member_name' => 'Ann Wambui',
                'amount_paid' => 1000.00,
                'status' => 'pending',
                'notes' => 'Co-payment required',
            ],
        ];

        foreach ($visits as $visit) {
            Visit::create($visit);
        }
    }
}
