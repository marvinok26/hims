<?php

namespace Database\Seeders;

use App\Models\LabTest;
use Illuminate\Database\Seeder;

class LabTestSeeder extends Seeder
{
    public function run(): void
    {
        $tests = [
            // Hematology Tests
            [
                'test_name' => 'Complete Blood Count (CBC)',
                'category' => 'Hematology',
                'description' => 'Comprehensive blood test measuring red cells, white cells, hemoglobin, hematocrit, and platelets',
                'price' => 800.00,
                'sample_type' => 'blood_whole',
                'turnaround_time' => 2,
                'unit_of_measure' => 'varies',
                'normal_range_text' => 'WBC: 4-11 x10³/µL, RBC: 4.5-5.5 x10⁶/µL, Hgb: 13-17 g/dL (M), 12-15 g/dL (F), Platelets: 150-400 x10³/µL',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '3ml EDTA blood',
                'requires_fasting' => false,
            ],
            [
                'test_name' => 'Hemoglobin',
                'category' => 'Hematology',
                'description' => 'Measures the amount of hemoglobin in blood',
                'price' => 300.00,
                'sample_type' => 'blood_whole',
                'turnaround_time' => 1,
                'unit_of_measure' => 'g/dL',
                'normal_range_min' => '13',
                'normal_range_max' => '17',
                'normal_range_text' => 'Male: 13-17 g/dL, Female: 12-15 g/dL',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '2ml EDTA blood',
                'requires_fasting' => false,
            ],
            [
                'test_name' => 'Blood Group & Rh',
                'category' => 'Hematology',
                'description' => 'Determines ABO blood group and Rhesus factor',
                'price' => 500.00,
                'sample_type' => 'blood_whole',
                'turnaround_time' => 2,
                'normal_range_text' => 'A+, A-, B+, B-, AB+, AB-, O+, O-',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '3ml EDTA blood',
                'requires_fasting' => false,
            ],

            // Clinical Chemistry
            [
                'test_name' => 'Fasting Blood Sugar (FBS)',
                'category' => 'Diabetes',
                'description' => 'Measures blood glucose levels after fasting',
                'price' => 400.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 1,
                'unit_of_measure' => 'mg/dL',
                'normal_range_min' => '70',
                'normal_range_max' => '100',
                'preparation_instructions' => 'Fast for 8-12 hours before test',
                'sample_requirements' => '2ml blood (fluoride tube)',
                'requires_fasting' => true,
            ],
            [
                'test_name' => 'Random Blood Sugar (RBS)',
                'category' => 'Diabetes',
                'description' => 'Measures blood glucose at any time',
                'price' => 300.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 1,
                'unit_of_measure' => 'mg/dL',
                'normal_range_min' => '70',
                'normal_range_max' => '140',
                'preparation_instructions' => 'No fasting required',
                'sample_requirements' => '2ml blood (fluoride tube)',
                'requires_fasting' => false,
            ],
            [
                'test_name' => 'HbA1c (Glycated Hemoglobin)',
                'category' => 'Diabetes',
                'description' => 'Measures average blood sugar over past 2-3 months',
                'price' => 1200.00,
                'sample_type' => 'blood_whole',
                'turnaround_time' => 24,
                'unit_of_measure' => '%',
                'normal_range_min' => '4',
                'normal_range_max' => '5.6',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '3ml EDTA blood',
                'requires_fasting' => false,
            ],

            // Liver Function Tests
            [
                'test_name' => 'Liver Function Tests (LFT)',
                'category' => 'Liver Function',
                'description' => 'Panel testing liver enzymes and proteins',
                'price' => 1500.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 4,
                'normal_range_text' => 'ALT: 7-55 U/L, AST: 8-48 U/L, ALP: 40-129 U/L, Total Bilirubin: 0.3-1.2 mg/dL',
                'preparation_instructions' => 'Fasting for 8-12 hours recommended',
                'sample_requirements' => '5ml blood (plain tube)',
                'requires_fasting' => true,
            ],

            // Kidney Function Tests
            [
                'test_name' => 'Kidney Function Tests (KFT)',
                'category' => 'Kidney Function',
                'description' => 'Panel testing kidney function markers',
                'price' => 1200.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 4,
                'normal_range_text' => 'Creatinine: 0.6-1.2 mg/dL, Urea: 15-40 mg/dL, Uric Acid: 3.5-7.2 mg/dL',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '5ml blood (plain tube)',
                'requires_fasting' => false,
            ],
            [
                'test_name' => 'Serum Creatinine',
                'category' => 'Kidney Function',
                'description' => 'Measures creatinine levels to assess kidney function',
                'price' => 500.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 2,
                'unit_of_measure' => 'mg/dL',
                'normal_range_min' => '0.6',
                'normal_range_max' => '1.2',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '3ml blood (plain tube)',
                'requires_fasting' => false,
            ],

            // Lipid Profile
            [
                'test_name' => 'Lipid Profile',
                'category' => 'Lipid Profile',
                'description' => 'Comprehensive cholesterol and triglyceride panel',
                'price' => 1800.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 4,
                'normal_range_text' => 'Total Cholesterol: <200 mg/dL, LDL: <100 mg/dL, HDL: >40 mg/dL (M), >50 mg/dL (F), Triglycerides: <150 mg/dL',
                'preparation_instructions' => 'Fast for 9-12 hours before test',
                'sample_requirements' => '5ml blood (plain tube)',
                'requires_fasting' => true,
            ],

            // Immunology & Serology
            [
                'test_name' => 'HIV Screening',
                'category' => 'Immunology',
                'description' => 'Screening test for HIV antibodies',
                'price' => 1000.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 2,
                'normal_range_text' => 'Non-Reactive',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '3ml blood (plain tube)',
                'requires_fasting' => false,
            ],
            [
                'test_name' => 'Hepatitis B Surface Antigen (HBsAg)',
                'category' => 'Immunology',
                'description' => 'Screening for Hepatitis B infection',
                'price' => 1200.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 24,
                'normal_range_text' => 'Non-Reactive',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '3ml blood (plain tube)',
                'requires_fasting' => false,
            ],

            // Urinalysis
            [
                'test_name' => 'Urinalysis (Complete)',
                'category' => 'Urinalysis',
                'description' => 'Comprehensive urine examination',
                'price' => 600.00,
                'sample_type' => 'urine',
                'turnaround_time' => 2,
                'normal_range_text' => 'Color: Pale yellow, Appearance: Clear, pH: 4.5-8.0, No protein, glucose, ketones, or blood',
                'preparation_instructions' => 'Collect first morning urine sample',
                'sample_requirements' => '20ml clean catch midstream urine',
                'requires_fasting' => false,
            ],

            // Microbiology
            [
                'test_name' => 'Malaria Test (Blood Film)',
                'category' => 'Parasitology',
                'description' => 'Microscopic examination for malaria parasites',
                'price' => 500.00,
                'sample_type' => 'blood_whole',
                'turnaround_time' => 1,
                'normal_range_text' => 'No parasites seen',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => 'Finger prick blood',
                'requires_fasting' => false,
            ],
            [
                'test_name' => 'Stool Analysis',
                'category' => 'Parasitology',
                'description' => 'Microscopic examination of stool for parasites and abnormalities',
                'price' => 700.00,
                'sample_type' => 'stool',
                'turnaround_time' => 2,
                'normal_range_text' => 'No parasites, ova, or cysts seen',
                'preparation_instructions' => 'Collect fresh stool sample',
                'sample_requirements' => 'Fresh stool in clean container',
                'requires_fasting' => false,
            ],

            // Hormones
            [
                'test_name' => 'Thyroid Function Tests (TFT)',
                'category' => 'Hormones',
                'description' => 'Panel of thyroid hormones',
                'price' => 2500.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 24,
                'normal_range_text' => 'TSH: 0.4-4.0 mIU/L, T3: 80-200 ng/dL, T4: 5-12 µg/dL',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '5ml blood (plain tube)',
                'requires_fasting' => false,
            ],

            // Cardiac Markers
            [
                'test_name' => 'Troponin I',
                'category' => 'Cardiac Markers',
                'description' => 'Cardiac enzyme for heart attack diagnosis',
                'price' => 2000.00,
                'sample_type' => 'blood_serum',
                'turnaround_time' => 2,
                'unit_of_measure' => 'ng/mL',
                'normal_range_min' => '0',
                'normal_range_max' => '0.04',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '3ml blood (plain tube)',
                'requires_fasting' => false,
            ],

            // Coagulation
            [
                'test_name' => 'Prothrombin Time (PT/INR)',
                'category' => 'Coagulation',
                'description' => 'Measures blood clotting time',
                'price' => 800.00,
                'sample_type' => 'blood_plasma',
                'turnaround_time' => 2,
                'normal_range_text' => 'PT: 11-13.5 seconds, INR: 0.8-1.1',
                'preparation_instructions' => 'No special preparation required',
                'sample_requirements' => '3ml blood (citrate tube)',
                'requires_fasting' => false,
            ],
        ];

        foreach ($tests as $index => $testData) {
            LabTest::create(array_merge($testData, [
                'test_code' => 'LAB' . str_pad($index + 1, 5, '0', STR_PAD_LEFT),
                'is_active' => true,
            ]));
        }
    }
}
