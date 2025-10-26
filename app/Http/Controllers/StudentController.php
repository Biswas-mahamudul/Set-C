<?php

// app/Http/Controllers/StudentController.php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a list of all students with their enrolled subjects.
     */
    public function index()
    {
        // Use 'with' to eagerly load the subjects relationship to prevent the N+1 query problem.
        $students = Student::with('subjects')->get(); 
        
        return view('students.index', compact('students'));
    }

    // ----------------------------------------------------------------------
    // METHODS FOR MANAGING ENROLLMENT
    // ----------------------------------------------------------------------

    /**
     * Show the enrollment form for a specific student.
     */
    public function showEnrollmentForm(Student $student)
    {
        $allSubjects = Subject::all();
        
        // Get the IDs of subjects the student is already enrolled in
        $enrolledSubjectIds = $student->subjects->pluck('id')->toArray();

        return view('students.enrollment', compact('student', 'allSubjects', 'enrolledSubjectIds'));
    }

    /**
     * Handle the POST request to update a student's subject enrollment.
     * Uses the powerful sync() method.
     */
    public function enroll(Request $request, Student $student)
    {
        // 1. Validate the incoming request data
        $request->validate([
            // Ensure 'subject_ids' is an array of valid subject IDs (optional)
            'subject_ids' => 'nullable|array', 
            'subject_ids.*' => 'exists:subjects,id',
        ]);
        
        // 2. Get the array of subject IDs from the request (or an empty array if none selected)
        $subjectIds = $request->input('subject_ids', []);

        // 3. Use the sync() method:
        //    - It attaches any new IDs (enrollments)
        //    - It detaches any old IDs not present in the new array (drops classes)
        $student->subjects()->sync($subjectIds);

        return redirect()->route('students.index')
                         ->with('success', 'Enrollment updated successfully for ' . $student->first_name);
    }

    /**
     * Simple action to detach one specific subject (dropping a class).
     */
    public function dropSubject(Student $student, Subject $subject)
    {
        // Use detach() to remove the specific link in the pivot table
        $student->subjects()->detach($subject->id);

        return back()->with('success', $student->first_name . ' dropped ' . $subject->name . '.');
    }
}