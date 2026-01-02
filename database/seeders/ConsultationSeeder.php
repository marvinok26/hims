<?php

namespace Database\Seeders;

use App\Models\Consultation;
use App\Models\Visit;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConsultationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = User::where('role', 'doctor')->pluck('id')->toArray();

        $visits = Visit::whereHas('vitals')
            ->with('patient')
            ->get();

        $complaints = [
            'Fever and headache',
            'Persistent cough',
            'Abdominal pain',
            'Back pain',
            'Joint pain',
            'Chest pain',
            'Dizziness',
            'Nausea and vomiting',
            'Fatigue',
            'Shortness of breath',
        ];

        $diagnoses = [
            'Upper Respiratory Tract Infection',
            'Malaria',
            'Gastritis',
            'Hypertension',
            'Diabetes Mellitus Type 2',
            'Urinary Tract Infection',
            'Pneumonia',
            'Arthritis',
            'Migraine',
            'Acute Gastroenteritis',
        ];

        $decisions = ['pharmacy', 'laboratory', 'admission', 'discharge', 'refer'];

        foreach ($visits->take(intval($visits->count() * 0.6)) as $visit) {
            $complaint = $complaints[array_rand($complaints)];
            $diagnosis = $diagnoses[array_rand($diagnoses)];
            $decision = $decisions[array_rand($decisions)];

            Consultation::create([
                'patient_id' => $visit->patient_id,
                'visit_id' => $visit->id,
                'doctor_id' => $doctors[array_rand($doctors)],
                'presenting_complaint' => $complaint,
                'history_of_presenting_complaint' => "Patient reports " . strtolower($complaint) . " for the past 3-5 days. Symptoms have been progressively worsening.",
                'past_medical_history' => rand(0, 1) ? 'No significant past medical history' : 'History of hypertension',
                'previous_medications' => rand(0, 1) ? null : 'Paracetamol, Amoxicillin',
                'examination_findings' => 'Patient appears in mild distress. Vital signs reviewed. ' . (rand(0, 1) ? 'No abnormalities detected on physical examination.' : 'Some tenderness noted on palpation.'),
                'diagnosis' => $diagnosis,
                'treatment_plan' => $this->getTreatmentPlan($diagnosis),
                'clinical_notes' => 'Patient counseled on medication adherence and lifestyle modifications. Follow-up advised in ' . rand(1, 4) . ' weeks.',
                'decision' => $decision,
                'decision_notes' => $this->getDecisionNotes($decision),
                'created_at' => $visit->visit_date,
                'updated_at' => $visit->visit_date,
            ]);
        }
    }

    private function getTreatmentPlan(string $diagnosis): string
    {
        $plans = [
            'Upper Respiratory Tract Infection' => 'Prescribe Amoxicillin 500mg TDS for 5 days, Paracetamol 1g PRN for fever, encourage fluid intake',
            'Malaria' => 'Prescribe AL (Artemether-Lumefantrine) according to weight, order blood smear for confirmation',
            'Gastritis' => 'Prescribe Omeprazole 20mg OD for 4 weeks, advise dietary modifications',
            'Hypertension' => 'Prescribe Amlodipine 5mg OD, lifestyle modifications, reduce salt intake',
            'Diabetes Mellitus Type 2' => 'Prescribe Metformin 500mg BD, dietary counseling, regular blood glucose monitoring',
            'Urinary Tract Infection' => 'Prescribe Nitrofurantoin 100mg BD for 5 days, encourage fluid intake',
            'Pneumonia' => 'Prescribe Amoxicillin-Clavulanate 1g BD for 7 days, consider admission if severe',
            'Arthritis' => 'Prescribe Diclofenac 50mg BD, physiotherapy referral',
            'Migraine' => 'Prescribe Sumatriptan 50mg PRN, identify and avoid triggers',
            'Acute Gastroenteritis' => 'ORS, Loperamide PRN, dietary advice, observe for dehydration',
        ];

        return $plans[$diagnosis] ?? 'Continue supportive care and monitor symptoms';
    }

    private function getDecisionNotes(string $decision): string
    {
        $notes = [
            'pharmacy' => 'Patient to proceed to pharmacy for medication dispensing',
            'laboratory' => 'Patient requires lab tests before treatment can proceed',
            'admission' => 'Patient requires admission for further monitoring and management',
            'discharge' => 'Patient stable for discharge with follow-up instructions',
            'refer' => 'Patient referred to specialist for further evaluation',
        ];

        return $notes[$decision] ?? '';
    }
}
