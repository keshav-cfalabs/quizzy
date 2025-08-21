<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'session_id',
    ];

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class, 'guest_session_id', 'session_id');
    }
}