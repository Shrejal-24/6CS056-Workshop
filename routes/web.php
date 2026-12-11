<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/

// List all students.
Route::get('/students', function () {
    $students = Student::all();

    return view('student.list', compact('students'));
})->name('students.index');

// Show the create form.
Route::get('/students/create', function () {
    return view('student.create');
})->name('students.create');

// Store a new student.
Route::post('/students', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students,email',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    Student::create($validated);

    return redirect()
        ->route('students.index')
        ->with('success', 'Student created successfully.');
})->name('students.store');

// Show the edit form.
Route::get('/students/{id}/edit', function ($id) {
    $student = Student::findOrFail($id);

    return view('student.edit', compact('student'));
})->name('students.edit');

// Update an existing student.
Route::put('/students/{id}', function (Request $request, $id) {
    $student = Student::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('students')->ignore($student->id),
        ],
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect()
        ->route('students.index')
        ->with('success', 'Student updated successfully.');
})->name('students.update');

// Delete a student.
Route::delete('/students/{id}', function ($id) {
    $student = Student::findOrFail($id);

    $student->delete();

    return redirect()
        ->route('students.index')
        ->with('success', 'Student deleted successfully.');
})->name('students.destroy');

// Show a single student.
Route::get('/students/{id}', function ($id) {
    $student = Student::findOrFail($id);

    return view('student.detail', compact('student'));
})->name('students.show');

/*
|--------------------------------------------------------------------------
| Course Routes
|--------------------------------------------------------------------------
*/

// List all courses.
Route::get('/courses', function () {
    $courses = Course::all();

    return view('course.list', compact('courses'));
})->name('courses.index');

// Show the create form.
Route::get('/courses/create', function () {
    return view('course.create');
})->name('courses.create');

// Store a new course.
Route::post('/courses', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'boolean',
    ]);

    $validated['is_active'] = $request->boolean('is_active');

    Course::create($validated);

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course created successfully.');
})->name('courses.store');

// Show the edit form.
Route::get('/courses/{id}/edit', function ($id) {
    $course = Course::findOrFail($id);

    return view('course.edit', compact('course'));
})->name('courses.edit');

// Update an existing course.
Route::put('/courses/{id}', function (Request $request, $id) {
    $course = Course::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'duration' => 'required|integer|min:1',
        'fee' => 'required|numeric|min:0',
        'difficulty' => 'required|in:Easy,Medium,Hard',
        'is_active' => 'boolean',
    ]);

    $validated['is_active'] = $request->boolean('is_active');

    $course->update($validated);

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course updated successfully.');
})->name('courses.update');

// Delete a course.
Route::delete('/courses/{id}', function ($id) {
    $course = Course::findOrFail($id);

    $course->delete();

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course deleted successfully.');
})->name('courses.destroy');

// Show a single course.
Route::get('/courses/{id}', function ($id) {
    $course = Course::findOrFail($id);

    return view('course.detail', compact('course'));
})->name('courses.show');
