
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <!-- Page heading -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="h3 mb-0">Courses</h1>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Add Course
        </a>

    </div>


    <!-- Course search -->
    <div class="form-group mb-3">

        <label for="course-search" class="form-label">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            class="form-control"
            placeholder="Search by course name..."
        >

    </div>


    <!-- Course table -->
    <div class="table-responsive">

        <table class="table table-striped align-middle">

            <thead>

                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>

            </thead>


            <tbody id="course-results">

                @forelse ($courses as $course)

                    <tr>

                        <td>{{ $course->id }}</td>

                        <td>{{ $course->name }}</td>

                        <td>{{ $course->duration }} wks</td>

                        <td>{{ number_format($course->fee, 2) }}</td>

                        <td>{{ $course->difficulty }}</td>

                        <td>

                            <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">

                                {{ $course->is_active ? 'Active' : 'Inactive' }}

                            </span>

                        </td>

                        <td class="text-end">

                            <a
                                href="{{ route('courses.show', $course) }}"
                                class="btn btn-sm btn-info"
                            >
                                View
                            </a>

                            <a
                                href="{{ route('courses.edit', $course) }}"
                                class="btn btn-sm btn-warning"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('courses.destroy', $course) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Delete this course?');"
                            >

                                @csrf

                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No courses found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <!-- Course search JavaScript -->
    <script>

        const searchInput = document.querySelector('#course-search');

        const courseResults = document.querySelector('#course-results');

        let searchTimeout = null;

        let courseController = null;


        // Escape HTML to prevent unsafe content from being inserted.
        function escapeHtml(value) {

            return String(value ?? '').replace(/[&<>"']/g, character => ({

                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'

            })[character]);

        }


        // Build a course table row.
        function buildTableRow(course) {

            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');


            return `

                <tr>

                    <td>${course.id}</td>

                    <td>${escapeHtml(course.name)}</td>

                    <td>${course.duration} wks</td>

                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>

                    <td>${escapeHtml(course.difficulty)}</td>

                    <td>

                        <span class="badge ${course.is_active ? 'bg-success' : 'bg-secondary'}">

                            ${course.is_active ? 'Active' : 'Inactive'}

                        </span>

                    </td>

                    <td class="text-end">

                        <a
                            href="/courses/${course.id}"
                            class="btn btn-sm btn-info"
                        >
                            View
                        </a>

                        <a
                            href="/courses/${course.id}/edit"
                            class="btn btn-sm btn-warning"
                        >
                            Edit
                        </a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Delete this course?');"
                        >

                            <input
                                type="hidden"
                                name="_token"
                                value="${escapeHtml(csrfToken)}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button class="btn btn-sm btn-danger">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            `;

        }


        // Search courses using Fetch API.
        async function searchCourses(search) {

            // Cancel previous request.
            if (courseController) {

                courseController.abort();

            }

            // Create new controller.
            courseController = new AbortController();


            try {

                // Build URL parameters.
                const params = new URLSearchParams({

                    search: search

                });


                // Create URL.
                const url = `{{ route('courses.search') }}?${params.toString()}`;


                // Send Fetch request.
                const response = await fetch(url, {

                    signal: courseController.signal,

                    headers: {
                        'Accept': 'application/json'
                    }

                });


                // Check response.
                if (!response.ok) {

                    throw new Error('Failed to search courses.');

                }


                // Convert response to JSON.
                const courses = await response.json();


                // Clear existing table rows.
                courseResults.innerHTML = '';


                // Check whether courses exist.
                if (courses.length === 0) {

                    courseResults.innerHTML = `

                        <tr>

                            <td colspan="7" class="text-center text-muted">

                                No courses found.

                            </td>

                        </tr>

                    `;

                    return;

                }


                // Create a row for each course.
                courses.forEach(course => {

                    courseResults.innerHTML += buildTableRow(course);

                });


            } catch (error) {

                // Ignore cancelled requests.
                if (error.name === 'AbortError') {

                    return;

                }


                console.error('Course search error:', error);


                courseResults.innerHTML = `

                    <tr>

                        <td colspan="7" class="text-center text-danger">

                            Unable to load courses. Please try again.

                        </td>

                    </tr>

                `;

            }

        }


        // Debounced search input.
        searchInput.addEventListener('input', function() {

            // Clear previous timer.
            clearTimeout(searchTimeout);


            // Start a new timer.
            searchTimeout = setTimeout(() => {

                searchCourses(this.value.trim());

            }, 400);

        });

    </script>

@endsection
