<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'visit_id',
        'patient_id',
        'visit_date',
        'payment_mode',
        'insurance_provider',
        'insurance_number',
        'insurance_member_name',
        'amount_paid',
        'status',
        'notes',
    ];

    protected $casts = [
        'visit_date' => 'datetime',
        'amount_paid' => 'decimal:2',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
