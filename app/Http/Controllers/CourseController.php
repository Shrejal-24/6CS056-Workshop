<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display a listing of the courses visible to the current user.
     *
     * Administrators see every course; regular users only see their own.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = $user->role === 'admin'
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', compact('courses'));
    }

    /**
     * Return the courses the current user is allowed to see as JSON.
     *
     * The same ownership scope as index() is applied here, so a regular
     * user can never use the search endpoint to read another user's data.
     */
    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $user = $request->user();

        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        $courses = $query
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%');
            })
            ->latest()
            ->select(['id', 'name', 'duration', 'fee', 'difficulty', 'is_active'])
            ->get();

        return response()->json($courses);
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        return view('course.create');
    }

    /**
     * Store a newly created course in storage.
     *
     * The owner is always the authenticated user; ownership is never
     * taken from request input.
     */
    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    /**
     * Update the specified course in storage.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified course from storage.
     */
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
