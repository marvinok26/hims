<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Hospital Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains all hospital-specific configuration values that
    | should not be hardcoded in views or controllers.
    |
    */

    'name' => env('HOSPITAL_NAME', 'Hospital Management System'),

    'support' => [
        'phone' => env('HOSPITAL_SUPPORT_PHONE', '+254 712 345 678'),
        'email' => env('HOSPITAL_SUPPORT_EMAIL', 'support@hms.com'),
    ],

    'gender_options' => [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
    ],

    'payment_modes' => [
        'cash' => 'Cash',
        'mpesa' => 'M-Pesa',
        'insurance' => 'Insurance',
    ],

    'country_codes' => [
        '+254' => 'KE (Kenya)',
        '+255' => 'TZ (Tanzania)',
        '+256' => 'UG (Uganda)',
        '+250' => 'RW (Rwanda)',
        '+1' => 'US/CA',
        '+44' => 'UK',
    ],

    'visit_statuses' => [
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ],

    'medicine_categories' => [
        'Analgesics' => 'Analgesics (Pain Relievers)',
        'Antibiotics' => 'Antibiotics',
        'Antivirals' => 'Antivirals',
        'Antimalarials' => 'Antimalarials',
        'Antifungals' => 'Antifungals',
        'Antihistamines' => 'Antihistamines',
        'Antihypertensives' => 'Antihypertensives',
        'Antidiabetics' => 'Antidiabetics',
        'Vitamins' => 'Vitamins & Supplements',
        'Gastrointestinal' => 'Gastrointestinal',
        'Respiratory' => 'Respiratory',
        'Dermatological' => 'Dermatological',
        'Cardiovascular' => 'Cardiovascular',
        'Other' => 'Other',
    ],

    'dosage_forms' => [
        'tablet' => 'Tablet',
        'capsule' => 'Capsule',
        'syrup' => 'Syrup',
        'injection' => 'Injection',
        'cream' => 'Cream',
        'ointment' => 'Ointment',
        'drops' => 'Drops',
        'inhaler' => 'Inhaler',
        'suppository' => 'Suppository',
        'powder' => 'Powder',
    ],

    'units_of_measure' => [
        'tablets' => 'Tablets',
        'capsules' => 'Capsules',
        'ml' => 'Milliliters (ml)',
        'mg' => 'Milligrams (mg)',
        'grams' => 'Grams (g)',
        'units' => 'Units',
        'pieces' => 'Pieces',
    ],

    'lab_test_categories' => [
        'Hematology' => 'Hematology (Blood Tests)',
        'Clinical Chemistry' => 'Clinical Chemistry',
        'Immunology' => 'Immunology & Serology',
        'Microbiology' => 'Microbiology',
        'Urinalysis' => 'Urinalysis',
        'Parasitology' => 'Parasitology',
        'Hormones' => 'Hormones & Endocrinology',
        'Liver Function' => 'Liver Function Tests',
        'Kidney Function' => 'Kidney Function Tests',
        'Cardiac Markers' => 'Cardiac Markers',
        'Lipid Profile' => 'Lipid Profile',
        'Diabetes' => 'Diabetes Monitoring',
        'Tumor Markers' => 'Tumor Markers',
        'Coagulation' => 'Coagulation Studies',
        'Other' => 'Other Tests',
    ],

    'lab_sample_types' => [
        'blood_serum' => 'Blood (Serum)',
        'blood_plasma' => 'Blood (Plasma)',
        'blood_whole' => 'Blood (Whole Blood)',
        'urine' => 'Urine',
        'stool' => 'Stool',
        'sputum' => 'Sputum',
        'csf' => 'Cerebrospinal Fluid (CSF)',
        'swab' => 'Swab',
        'tissue' => 'Tissue Sample',
        'other' => 'Other',
    ],

    'lab_sample_status' => [
        'ordered' => 'Ordered',
        'collected' => 'Sample Collected',
        'processing' => 'Processing',
        'ready' => 'Results Ready',
    ],
];
