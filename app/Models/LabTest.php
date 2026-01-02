<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabTest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'test_code',
        'test_name',
        'category',
        'description',
        'price',
        'sample_type',
        'turnaround_time',
        'unit_of_measure',
        'normal_range_min',
        'normal_range_max',
        'normal_range_text',
        'preparation_instructions',
        'sample_requirements',
        'requires_fasting',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'requires_fasting' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function labOrders()
    {
        return $this->hasMany(LabOrder::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(LabTestAuditLog::class);
    }

    public function getNormalRangeAttribute()
    {
        if ($this->normal_range_text) {
            return $this->normal_range_text;
        }

        if ($this->normal_range_min && $this->normal_range_max) {
            return "{$this->normal_range_min} - {$this->normal_range_max} {$this->unit_of_measure}";
        }

        return '-';
    }
}
