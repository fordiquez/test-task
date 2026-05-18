<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'token', 'is_active', 'expires_at'])]
class AccessLink extends Model
{
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function results()
    {
        return $this->hasMany(LuckyResult::class);
    }

    public function isValid(): bool
    {
        return $this->is_active && now()->lt($this->expires_at);
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }
}
