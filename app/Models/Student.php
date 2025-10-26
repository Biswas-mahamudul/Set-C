<?php

// app/Models/Student.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    // ... other model properties (fillable, casts, etc.) ...

    /**
     * The subjects that belong to the student.
     */
    public function subjects(): BelongsToMany
    {
        // Links to the Subject model through the 'student_subject' pivot table.
        return $this->belongsToMany(Subject::class);
    }
}