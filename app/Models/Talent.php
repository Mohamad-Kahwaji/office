<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Talent extends Model
{
    protected $table = 'talent'; // غيّرها إلى 'talents' إذا كان اسم الجدول بالجمع في الـ Migration

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'directorate_id',
        'qualification_id',
        'specialization_id',
        'skill_id',
        'experience_years',
        'cv_url', // طابقه مع اسم العمود في جدولك (مثلاً drive_url أو cv_path)
        'notes',
    ];

    public function directorate(): BelongsTo
    {
        return $this->belongsTo(Directorate::class);
    }

    public function qualification(): BelongsTo
    {
        return $this->belongsTo(Qualification::class);
    }

    public function specialization(): BelongsTo
    {
        return $this->belongsTo(Specialization::class);
    }

    public function skill(): BelongsTo
    {
        return $this->belongsTo(Skills::class);
    }

    public function getDownloadUrlAttribute(): ?string
    {
        $url = trim((string) ($this->cv_url ?? $this->drive_url ?? ''));
        if ($url === '') {
            return null;
        }

        if (preg_match('#/file/d/([a-zA-Z0-9_-]+)#', $url, $m) || preg_match('#[?&]id=([a-zA-Z0-9_-]+)#', $url, $m)) {
            return "https://drive.google.com/uc?export=download&id={$m[1]}";
        }

        return $url;
    }
}
