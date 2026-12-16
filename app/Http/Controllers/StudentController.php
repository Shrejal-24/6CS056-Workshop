<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display the student page.
     *
     * Student records are loaded separately from the data() endpoint so
     * that the initial page request never queries the students table.
     */
    public function index()
    {
        return view('student.list');
    }

    /**
     * Return a paginated, optionally filtered list of students as JSON.
     */
    public function data(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 10;

        $query = Student::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        $total = $query->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min($page, $lastPage);

        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get(['id', 'name', 'email', 'phone']);

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
            // Per-page size/total let the client compute sequential
            // numbering (S.N.) across pages without using database IDs.
            'per_page' => $perPage,
            'total' => $total,
        ]);
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully.");
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student, Request $request)
    {
        $student->delete();

        // The student listing deletes via Fetch so it can reload the
        // current page (and renumber S.N.) without a full page reload.
        // Normal form submissions keep the original redirect behaviour.
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Student deleted successfully.',
            ]);
        }

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
