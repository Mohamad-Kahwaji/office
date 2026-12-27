<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportChallenge extends Model
{
    protected $fillable = [
        'monthly_report_id',
        'challenge',
        'category',
        'impact_level',
        'causes',
        'expected_impact',
        'responsible_entity',
        'current_status',
        'proposed_solutions',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(MonthlyReport::class, 'monthly_report_id');
    }
}
