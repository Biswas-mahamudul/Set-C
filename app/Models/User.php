<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    // User একজন Employee এর সাথে যুক্ত
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    // User এর অনেক Client আছে
    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }
}