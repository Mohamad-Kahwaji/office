<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'assignee_type',
        'assignee_id',
        'created_by',
        'priority',
        'status',
        'rejection_note',
        'started_at',
        'completed_at',
        'duration_seconds',
    ];

    protected $casts = [
        'started_at'       => 'datetime',
        'completed_at'     => 'datetime',
        'duration_seconds' => 'integer',
    ];

    public const STATUSES = [
        'pending'     => 'معلق',
        'in_progress' => 'قيد التنفيذ',
        'completed'   => 'اكتمل',
        'rejected'    => 'مرفوض',
    ];

    public const PRIORITIES = [
        'urgent' => 'مستعجل',
        'first'  => 'أولوية أولى',
        'second' => 'أولوية ثانية',
        'third'  => 'أولوية ثالثة',
    ];

    // الشخص الموجهة له المهمة (Admin أو User)
    public function assignee(): MorphTo
    {
        return $this->morphTo();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getPriorityLabelAttribute(): string
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }

    // تحويل مدة التنفيذ لصيغة عربية واضحة مثل: 2 ساعة و 15 دقيقة
    public function getFormattedDurationAttribute(): ?string
    {
        if ($this->duration_seconds === null) {
            return null;
        }

        $seconds = $this->duration_seconds;
        $days    = intdiv($seconds, 86400);
        $hours   = intdiv($seconds % 86400, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs    = $seconds % 60;

        $parts = [];
        if ($days > 0)    $parts[] = "{$days} يوم";
        if ($hours > 0)   $parts[] = "{$hours} ساعة";
        if ($minutes > 0) $parts[] = "{$minutes} دقيقة";
        if (empty($parts)) $parts[] = "{$secs} ثانية";

        return implode(' و ', $parts);
    }
}
