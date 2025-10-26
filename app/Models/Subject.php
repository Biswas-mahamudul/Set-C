<?php

// app/Models/Subject.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Subject extends Model
{
    // ... other model properties (fillable, casts, etc.) ...

    /**
     * The students that are enrolled in this subject.
     */
    public function students(): BelongsToMany
    {
        // Links back to the Student model through the 'student_subject' pivot table.
        return $this->belongsToMany(Student::class);
    }
}