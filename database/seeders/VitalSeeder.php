<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\Visit;
use App\Models\Vital;
use App\Models\User;
use Illuminate\Database\Seeder;

class VitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get nurse users to record vitals
        $nurses = User::where('role', 'nurse')->get();

        if ($nurses->isEmpty()) {
            $this->command->warn('No nurses found. Please seed users first.');
            return;
        }

        // Get all visits
        $visits = Visit::with('patient')->get();

        if ($visits->isEmpty()) {
            $this->command->warn('No visits found. Please seed visits first.');
            return;
        }

        // Create vitals for 70% of visits (leaving 30% without vitals for triage queue)
        $visitsToProcess = $visits->random(min((int)($visits->count() * 0.7), $visits->count()));

        foreach ($visitsToProcess as $visit) {
            // Create 1-3 vital records per visit to show history
            $vitalCount = rand(1, 3);

            for ($i = 0; $i < $vitalCount; $i++) {
                Vital::create([
                    'patient_id' => $visit->patient_id,
                    'visit_id' => $visit->id,
                    'recorded_by' => $nurses->random()->id,
                    'blood_pressure_systolic' => rand(110, 140),
                    'blood_pressure_diastolic' => rand(70, 90),
                    'heart_rate' => rand(60, 100),
                    'temperature' => rand(360, 390) / 10, // 36.0 - 39.0
                    'respiratory_rate' => rand(12, 20),
                    'oxygen_saturation' => rand(95, 100),
                    'weight' => rand(450, 1000) / 10, // 45.0 - 100.0 kg
                    'height' => rand(150, 190), // 150 - 190 cm
                    'notes' => $i === 0 ? 'Initial vital signs' : ($i === 1 ? 'Follow-up vitals' : 'Final check'),
                    'created_at' => now()->subHours($vitalCount - $i),
                ]);
            }
        }

        $this->command->info('Created vitals for ' . $visitsToProcess->count() . ' visits.');
        $this->command->info('Remaining ' . ($visits->count() - $visitsToProcess->count()) . ' visits without vitals (in triage queue).');
    }
}
