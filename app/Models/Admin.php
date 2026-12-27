<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $table = 'admins';

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_blocked',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_blocked' => 'boolean',
    ];

    public function tasks(): MorphMany
    {
        return $this->morphMany(Task::class, 'assignee');
    }
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
