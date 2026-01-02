<?php

namespace Database\Seeders;

use App\Models\Prescription;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Database\Seeder;

class PrescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $consultations = Consultation::whereIn('decision', ['pharmacy', 'discharge'])->get();
        $pharmacists = User::where('role', 'pharmacist')->pluck('id')->toArray();

        $medications = [
            ['name' => 'Amoxicillin', 'dosage' => '500mg', 'frequency' => 'Three times daily', 'duration' => 5, 'quantity' => 15],
            ['name' => 'Paracetamol', 'dosage' => '1g', 'frequency' => 'As needed (max 4 times daily)', 'duration' => 7, 'quantity' => 28],
            ['name' => 'Omeprazole', 'dosage' => '20mg', 'frequency' => 'Once daily', 'duration' => 30, 'quantity' => 30],
            ['name' => 'Amlodipine', 'dosage' => '5mg', 'frequency' => 'Once daily', 'duration' => 30, 'quantity' => 30],
            ['name' => 'Metformin', 'dosage' => '500mg', 'frequency' => 'Twice daily', 'duration' => 30, 'quantity' => 60],
            ['name' => 'Diclofenac', 'dosage' => '50mg', 'frequency' => 'Twice daily', 'duration' => 7, 'quantity' => 14],
            ['name' => 'Ciprofloxacin', 'dosage' => '500mg', 'frequency' => 'Twice daily', 'duration' => 5, 'quantity' => 10],
            ['name' => 'Artemether-Lumefantrine', 'dosage' => '80mg/480mg', 'frequency' => 'Twice daily', 'duration' => 3, 'quantity' => 24],
            ['name' => 'Nitrofurantoin', 'dosage' => '100mg', 'frequency' => 'Twice daily', 'duration' => 5, 'quantity' => 10],
            ['name' => 'Ibuprofen', 'dosage' => '400mg', 'frequency' => 'Three times daily', 'duration' => 5, 'quantity' => 15],
        ];

        foreach ($consultations as $consultation) {
            $prescriptionCount = rand(1, 3);

            for ($i = 0; $i < $prescriptionCount; $i++) {
                $medication = $medications[array_rand($medications)];
                $isDispensed = rand(0, 100) < 70;

                Prescription::create([
                    'patient_id' => $consultation->patient_id,
                    'visit_id' => $consultation->visit_id,
                    'consultation_id' => $consultation->id,
                    'prescribed_by' => $consultation->doctor_id,
                    'medication_name' => $medication['name'],
                    'dosage' => $medication['dosage'],
                    'frequency' => $medication['frequency'],
                    'duration_days' => $medication['duration'],
                    'instructions' => $this->getInstructions($medication['name']),
                    'status' => $isDispensed ? (rand(0, 100) < 80 ? 'dispensed' : 'partial') : 'pending',
                    'quantity_prescribed' => $medication['quantity'],
                    'quantity_dispensed' => $isDispensed ? $medication['quantity'] : 0,
                    'dispensed_by' => $isDispensed ? $pharmacists[array_rand($pharmacists)] : null,
                    'dispensed_at' => $isDispensed ? $consultation->created_at->addMinutes(rand(30, 180)) : null,
                    'created_at' => $consultation->created_at,
                    'updated_at' => $consultation->created_at,
                ]);
            }
        }
    }

    private function getInstructions(string $medication): string
    {
        $instructions = [
            'Amoxicillin' => 'Take after meals. Complete the full course even if symptoms improve.',
            'Paracetamol' => 'Take only when needed for pain or fever. Do not exceed 4g per day.',
            'Omeprazole' => 'Take on empty stomach, 30 minutes before breakfast.',
            'Amlodipine' => 'Take at the same time each day. Do not stop without consulting doctor.',
            'Metformin' => 'Take with meals to reduce stomach upset.',
            'Diclofenac' => 'Take with food. Avoid alcohol. Stop if you develop stomach pain.',
            'Ciprofloxacin' => 'Avoid dairy products. Drink plenty of water.',
            'Artemether-Lumefantrine' => 'Take with fatty food or milk for better absorption.',
            'Nitrofurantoin' => 'Take with food or milk. Drink plenty of water.',
            'Ibuprofen' => 'Take with food. Avoid if you have stomach ulcers.',
        ];

        return $instructions[$medication] ?? 'Take as directed by your doctor.';
    }
}
