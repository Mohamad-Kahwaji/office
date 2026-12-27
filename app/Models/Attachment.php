<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'category',
        'file_path', // طابقه مع اسم عمود الرابط في جدول attachments
    ];

    public function getDownloadUrlAttribute(): ?string
    {
        $url = trim((string) ($this->file_path ?? $this->url ?? ''));
        if ($url === '') {
            return null;
        }

        if (preg_match('#/file/d/([a-zA-Z0-9_-]+)#', $url, $m) || preg_match('#[?&]id=([a-zA-Z0-9_-]+)#', $url, $m)) {
            return "https://drive.google.com/uc?export=download&id={$m[1]}";
        }

        return $url;
    }
}
