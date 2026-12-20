<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard with real counts from the database.
     *
     * Course counts use the same scope as the course index: administrators
     * see every course, regular users only their own.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $courseQuery = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        return view('dashboard', [
            'totalStudents' => Student::count(),
            'totalCourses' => (clone $courseQuery)->count(),
            'activeCourses' => (clone $courseQuery)->where('is_active', true)->count(),
        ]);
    }
}
