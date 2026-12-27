<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportEvent extends Model
{
    protected $fillable = [
        'monthly_report_id',
        'type',
        'title',
        'event_date',
        'target_audience',
        'expected_output',
        'location',
        'attendees_count',
        'notes',
    ];

    protected $casts = [
        'event_date'      => 'date',
        'attendees_count' => 'integer',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(MonthlyReport::class, 'monthly_report_id');
    }
}
