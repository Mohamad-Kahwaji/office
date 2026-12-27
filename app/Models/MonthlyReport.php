<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonthlyReport extends Model
{
    protected $fillable = [
        'department_name',
        'report_period',
        'prepared_by',
        'submitted_to',
        'director_name',
        'overall_progress',
        'generation_type',
        'status',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(ReportEvent::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ReportEvent::class)->where('type', 'activity');
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(ReportEvent::class)->where('type', 'meeting');
    }

    public function challenges(): HasMany
    {
        return $this->hasMany(ReportChallenge::class);
    }

    public function priorities(): HasMany
    {
        return $this->hasMany(ReportPriority::class);
    }
}
