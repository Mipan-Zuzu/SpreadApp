<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'authentication_id',
        'user_id',
        'title',
        'body',
        'scheduled_at',
        'color',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function authentication(): BelongsTo
    {
        return $this->belongsTo(Authentication::class);
    }
}
