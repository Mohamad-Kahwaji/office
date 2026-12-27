<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportPriority extends Model
{
    protected $fillable = [
        'monthly_report_id',
        'title',
        'priority',
        'start_date',
        'end_date',
        'assignee',
        'expected_output',
        'progress',
        'supporting_entities',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'progress'   => 'integer',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(MonthlyReport::class, 'monthly_report_id');
    }
}
