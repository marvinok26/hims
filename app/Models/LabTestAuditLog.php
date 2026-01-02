<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabTestAuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_test_id',
        'user_id',
        'action',
        'old_values',
        'new_values',
        'ip_address',
        'notes',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function labTest()
    {
        return $this->belongsTo(LabTest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
