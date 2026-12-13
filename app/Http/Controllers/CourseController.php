<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $this->visibleCourses($request)->latest()->get();

        return view('course.list', compact('courses'));
    }

    public function search(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $query = $this->visibleCourses($request);

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        return response()->json($query->latest()->get());
    }

    // Admin sees all courses, others see only their own
    private function visibleCourses(Request $request)
    {
        return $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $request->user()->courses()->create($this->validateCourse($request));

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($this->validateCourse($request));

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function validateCourse(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'in:Easy,Medium,Hard'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}