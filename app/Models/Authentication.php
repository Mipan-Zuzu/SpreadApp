<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Authentication extends Model
{
    protected $fillable = [
        'email',
    ];

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}
