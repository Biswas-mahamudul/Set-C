<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Employee extends Model
{
    // একজন Employee এর একাধিক User আছে
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // hasManyThrough: Employee -> User -> Client
    // এই রিলেশনশিপ Employee কে User মডেলের মাধ্যমে Client মডেলের ডেটা অ্যাক্সেস করতে সাহায্য করবে।
    public function clients(): HasManyThrough
    {
        return $this->hasManyThrough(Client::class, User::class);
    }
}