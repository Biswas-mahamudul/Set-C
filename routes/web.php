<?php

// routes/web.php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// --- HOME/WELCOME ROUTE (Optional) ---
Route::get('/', function () {
    return view('welcome');
});

// --- STUDENT ENROLLMENT ROUTES ---

// 1. Display the list of all students and their current enrollments (index view)
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// 2. Show the form to manage enrollment for a specific student
// Laravel's Route Model Binding automatically injects the Student model based on the {student} ID
Route::get('/students/{student}/enroll', [StudentController::class, 'showEnrollmentForm'])->name('students.enrollment.form');

// 3. Handle the form submission to update the student's enrollment status
// This uses the sync() method in the controller to attach/detach subjects
Route::post('/students/{student}/enroll', [StudentController::class, 'enroll'])->name('students.enroll');

// 4. Route to drop a single subject (Less common, but defined for completeness)
// This requires two IDs: the student and the subject to drop
Route::post('/students/{student}/drop/{subject}', [StudentController::class, 'dropSubject'])
    ->name('students.drop')
    ->middleware('web'); // Ensure sessions are available if you use flash messages
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');