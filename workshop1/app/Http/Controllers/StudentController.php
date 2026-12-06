<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Validation rules
    private function rules(?int $id = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($id)
            ],

            'phone' => 'required|string|max:20',

            'address' => 'required|string|max:500',

            'date_of_birth' => 'required|date|before:today',
        ];
    }


    // Display the student page only.
    public function index()
    {
        return view('students.index');
    }


    // Load, search and paginate students using Fetch API.
    public function data(Request $request)
    {
        // Get search term.
        $search = trim($request->input('search', ''));

        // Get requested page.
        $page = max(1, (int) $request->input('page', 1));

        // Number of students per page.
        $perPage = 10;

        // Create student query.
        $query = Student::query();

        // Apply search condition.
        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');

            });

        }

        // Count matching students.
        $total = (clone $query)->count();

        // Calculate last page.
        $lastPage = max(1, (int) ceil($total / $perPage));

        // Make sure requested page is valid.
        $page = min($page, $lastPage);

        // Retrieve only the required students.
        $students = $query
            ->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get([
                'id',
                'name',
                'email',
                'phone',
                'date_of_birth'
            ]);

        // Return JSON response.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage
        ]);
    }


    // Display create form.
    public function create()
    {
        return view('students.create');
    }


    // Store new student.
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Student::create($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully.');
    }


    // Display one student.
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }


    // Display edit form.
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }


    // Update student.
    public function update(Request $request, Student $student)
    {
        $data = $request->validate($this->rules($student->id));

        $student->update($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully.');
    }


    // Delete student.
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
