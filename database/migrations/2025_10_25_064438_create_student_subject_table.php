<?php

// database/migrations/YYYY_MM_DD_HHMMSS_create_student_subject_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_subject', function (Blueprint $table) {
            // Foreign key linking to the 'students' table
            $table->foreignId('student_id')
                  ->constrained() // Assumes the table is 'students' and the key is 'id'
                  ->onDelete('cascade'); // If a student is deleted, remove their enrollments
            
            // Foreign key linking to the 'subjects' table
            $table->foreignId('subject_id')
                  ->constrained() // Assumes the table is 'subjects' and the key is 'id'
                  ->onDelete('cascade'); // If a subject is deleted, remove the related enrollments
            
            // Set a composite primary key to prevent duplicate enrollments
            $table->primary(['student_id', 'subject_id']);
            
            // Note: A pivot table does not usually need its own primary 'id' or timestamps
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_subject');
    }
};