<?php

namespace Database\Seeders;

use App\Models\LabOrder;
use App\Models\LabTest;
use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Visit;
use App\Models\User;
use Illuminate\Database\Seeder;

class LabOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $consultations = Consultation::with(['patient', 'visit'])->get();
        $labTests = LabTest::where('is_active', true)->get();
        $labTechs = User::where('role', 'lab_technician')->get();
        $doctors = User::where('role', 'doctor')->get();

        if ($consultations->isEmpty() || $labTests->isEmpty() || $labTechs->isEmpty()) {
            $this->command->warn('Skipping lab orders: missing required data (consultations, lab tests, or lab techs)');
            return;
        }

        // Create orders with different statuses for testing
        $statuses = [
            'ordered' => 5,      // 5 pending sample collection
            'collected' => 3,    // 3 collected, ready for processing
            'processing' => 4,   // 4 being processed
            'ready' => 3,        // 3 completed with results
        ];

        $orderCount = 0;
        foreach ($statuses as $status => $count) {
            for ($i = 0; $i < $count; $i++) {
                $consultation = $consultations->random();
                $labTest = $labTests->random();
                $labTech = $labTechs->random();

                $createdAt = now()->subDays(rand(1, 7));

                $orderData = [
                    'patient_id' => $consultation->patient_id,
                    'visit_id' => $consultation->visit_id,
                    'consultation_id' => $consultation->id,
                    'lab_test_id' => $labTest->id,
                    'ordered_by' => $consultation->doctor_id,
                    'test_name' => $labTest->test_name,
                    'test_description' => $labTest->description,
                    'sample_status' => $status,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];

                // Sample collected
                if (in_array($status, ['collected', 'processing', 'ready'])) {
                    $orderData['sample_collected_at'] = $createdAt->copy()->addMinutes(rand(30, 180));
                    $orderData['collected_by'] = $labTech->id;
                }

                // Results ready
                if ($status === 'ready') {
                    $orderData['results'] = $this->getResults($labTest->test_name, $labTest);
                    $orderData['result_entered_by'] = $labTech->id;
                    $orderData['result_entered_at'] = $createdAt->copy()->addHours(rand(2, 48));
                    $orderData['result_reviewed_by_doctor'] = rand(0, 100) < 60;
                }

                LabOrder::create($orderData);
                $orderCount++;
            }
        }

        $this->command->info("Created {$orderCount} lab orders with various statuses for testing");
    }

    private function getResults(string $testName, LabTest $labTest): string
    {
        $results = [
            'Complete Blood Count (CBC)' => "WBC: 7.5 x10³/µL (Normal: 4-11)\nRBC: 4.8 x10⁶/µL (Normal: 4.5-5.5)\nHemoglobin: 13.5 g/dL (Normal: 13-17 M, 12-15 F)\nHematocrit: 40% (Normal: 40-54% M, 36-48% F)\nPlatelets: 250 x10³/µL (Normal: 150-400)\nMCV: 85 fL, MCH: 28 pg, MCHC: 33 g/dL\n\nInterpretation: All parameters within normal limits",

            'Hemoglobin' => "Hemoglobin: 13.8 g/dL\nNormal Range: 13-17 g/dL (Male), 12-15 g/dL (Female)\n\nInterpretation: Normal",

            'Blood Group & Rh' => rand(0, 100) < 50 ? "Blood Group: O\nRh Factor: Positive (O+)" : "Blood Group: A\nRh Factor: Positive (A+)",

            'Fasting Blood Sugar (FBS)' => "Fasting Blood Sugar: " . (rand(40, 120) / 10) . " mmol/L\nNormal Range: 3.9-5.6 mmol/L\n\nInterpretation: " . (rand(0, 100) < 70 ? "Normal" : "Slightly elevated - review with physician"),

            'Random Blood Sugar (RBS)' => "Random Blood Sugar: " . (rand(45, 140) / 10) . " mmol/L\nNormal Range: <11.1 mmol/L\n\nInterpretation: Within acceptable range",

            'HbA1c (Glycated Hemoglobin)' => "HbA1c: " . (rand(48, 78) / 10) . "%\nEstimated Average Glucose: " . (rand(50, 90) / 10) . " mmol/L\n\nInterpretation: " . (rand(0, 100) < 60 ? "Good glycemic control (Target: <6.5%)" : "Fair control - consider adjustment of therapy"),

            'Liver Function Tests (LFT)' => "ALT: 28 U/L (Normal: <40)\nAST: 32 U/L (Normal: <40)\nALP: 85 U/L (Normal: 30-120)\nTotal Bilirubin: 12 µmol/L (Normal: 3-20)\nDirect Bilirubin: 4 µmol/L (Normal: <5)\nAlbumin: 42 g/L (Normal: 35-50)\nTotal Protein: 72 g/L (Normal: 60-80)\n\nInterpretation: Normal liver function",

            'Kidney Function Tests (KFT)' => "Creatinine: 85 µmol/L (Normal: 62-106)\nUrea: 5.2 mmol/L (Normal: 2.5-7.5)\nSodium: 140 mmol/L (Normal: 135-145)\nPotassium: 4.2 mmol/L (Normal: 3.5-5.0)\nChloride: 102 mmol/L (Normal: 96-106)\neGFR: >90 mL/min/1.73m²\n\nInterpretation: Normal renal function",

            'Serum Creatinine' => "Serum Creatinine: " . rand(60, 110) . " µmol/L\nNormal Range: 62-106 µmol/L\n\nInterpretation: Within normal limits",

            'Lipid Profile' => "Total Cholesterol: 4.8 mmol/L (Target: <5.2)\nHDL Cholesterol: 1.4 mmol/L (Target: >1.0)\nLDL Cholesterol: 2.8 mmol/L (Target: <3.4)\nTriglycerides: 1.3 mmol/L (Target: <1.7)\nTotal/HDL Ratio: 3.4 (Target: <5.0)\n\nInterpretation: Desirable lipid levels",

            'HIV Screening' => rand(0, 100) < 90 ? "HIV Antibody Test: NEGATIVE\nHIV Antigen Test: NEGATIVE\n\nInterpretation: No evidence of HIV infection" : "HIV Screening: REACTIVE\nConfirmatory test recommended",

            'Hepatitis B Surface Antigen (HBsAg)' => rand(0, 100) < 85 ? "HBsAg: NEGATIVE\n\nInterpretation: No evidence of Hepatitis B infection" : "HBsAg: POSITIVE\nFurther testing recommended",

            'Urinalysis (Complete)' => "Physical Examination:\nColor: Yellow\nAppearance: Clear\n\nChemical Examination:\npH: 6.0 (Normal: 4.5-8.0)\nSpecific Gravity: 1.015 (Normal: 1.005-1.030)\nProtein: Negative\nGlucose: Negative\nKetones: Negative\nBlood: Negative\nBilirubin: Negative\nUrobilinogen: Normal\nLeukocyte Esterase: Negative\nNitrites: Negative\n\nMicroscopic Examination:\nRBC: 0-2/hpf\nWBC: 0-3/hpf\nEpithelial cells: Few\nCasts: None seen\nCrystals: None seen\nBacteria: None seen\n\nInterpretation: Normal urinalysis",

            'Malaria Test (Blood Film)' => rand(0, 100) < 70 ? "Thick Film: No malaria parasites seen\nThin Film: No malaria parasites seen\n\nInterpretation: NEGATIVE for malaria parasites" : "Thick Film: Malaria parasites DETECTED\nThin Film: Plasmodium falciparum trophozoites seen\nParasitemia: +\n\nInterpretation: POSITIVE for Plasmodium falciparum",

            'Stool Analysis' => "Macroscopic Examination:\nConsistency: Formed\nColor: Brown\nMucus: Absent\nBlood: Absent\n\nMicroscopic Examination:\nOva: Not seen\nCysts: Not seen\nTrophozoites: Not seen\nPus cells: 0-2/hpf\nRBC: Not seen\n\nInterpretation: Normal stool examination - no parasites detected",

            'Thyroid Function Tests (TFT)' => "TSH: 2.5 mIU/L (Normal: 0.4-4.0)\nFree T4: 15 pmol/L (Normal: 10-20)\nFree T3: 5.2 pmol/L (Normal: 3.5-6.5)\n\nInterpretation: Normal thyroid function (Euthyroid)",

            'Troponin I' => "Troponin I: " . (rand(1, 30) / 100) . " ng/mL\nNormal Range: <0.04 ng/mL\n\nInterpretation: " . (rand(0, 100) < 80 ? "Within normal limits - No evidence of acute myocardial injury" : "Elevated - Consistent with myocardial injury"),

            'Prothrombin Time (PT/INR)' => "Prothrombin Time: " . rand(11, 14) . " seconds (Normal: 11-13.5)\nINR: " . (rand(90, 130) / 100) . " (Normal: 0.8-1.2)\n\nInterpretation: Normal coagulation",
        ];

        return $results[$testName] ?? "Test Name: {$testName}\n\nResults: Test completed successfully.\nAll parameters measured are within normal reference ranges.\n\nNormal Range: {$labTest->normal_range}\n\nInterpretation: Normal findings. No abnormalities detected.";
    }
}
