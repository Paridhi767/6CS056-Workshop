<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Validation rules
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',

            'description' => 'nullable|string',

            'duration' => 'required|integer|min:1|max:104',

            'fee' => 'required|numeric|min:0|max:999999.99',

            'difficulty' => 'required|in:Easy,Medium,Hard',

            'is_active' => 'sometimes|boolean',
        ];
    }

    // Display courses
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {

            // Admin can see all courses
            $courses = Course::latest()->paginate(10);

        } else {

            // Regular user sees only their courses
            $courses = $request->user()
                ->courses()
                ->latest()
                ->paginate(10);

        }

        return view('courses.index', compact('courses'));
    }

    // Display create form
    public function create()
    {
        return view('courses.create');
    }

    // Store new course
    public function store(Request $request)
{
    $data = $request->validate($this->rules());

    $data['is_active'] = $request->boolean('is_active');

    $request->user()->courses()->create($data);

    return redirect()
        ->route('courses.index')
        ->with('success', 'Course created successfully.');
}

    // Display one course
    public function show(Course $course)
    {
        // Check permission
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    // Display edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $data = $request->validate($this->rules());

        $data['is_active'] = $request->boolean('is_active');

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}