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

            // Admin can see all courses.
            $courses = Course::latest()->get();

        } else {

            // Normal users can see only their own courses.
            $courses = $request->user()
                ->courses()
                ->latest()
                ->get();

        }

        return view('courses.index', compact('courses'));
    }


    // Search courses using Fetch API
    public function search(Request $request)
    {
        // Get search term from request.
        $search = trim($request->input('search', ''));

        // Check logged-in user.
        $user = $request->user();

        // Build course query.
        if ($user->role === 'admin') {

            // Admin searches all courses.
            $query = Course::query();

        } else {

            // Normal users search only their own courses.
            $query = $user->courses();

        }

        // Search courses by name.
        if ($search !== '') {

            $query->where('name', 'like', '%' . $search . '%');

        }

        // Retrieve matching courses.
        $courses = $query->latest()->get();

        // Return results as JSON.
        return response()->json($courses);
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

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }


    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
