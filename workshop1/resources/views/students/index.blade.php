
@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <!-- Student heading -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="h3 mb-0">Students</h1>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Add Student
        </a>

    </div>


    <!-- Student search -->
    <div class="form-group mb-3">

        <label for="student-search" class="form-label">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            class="form-control"
            placeholder="Search by name, email or phone..."
        >

    </div>


    <!-- Student table -->
    <div class="table-responsive">

        <table class="table table-striped align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Phone</th>

                    <th>Date of birth</th>

                    <th class="text-end">Actions</th>

                </tr>

            </thead>


            <!-- JavaScript will insert students here -->
            <tbody id="student-table-body">

                {{-- Students will be loaded using Fetch API --}}

            </tbody>

        </table>

    </div>


    <!-- Pagination controls -->
    <div id="student-pagination" class="d-flex align-items-center gap-3 mt-3">

        <button
            type="button"
            id="student-previous"
            class="btn btn-secondary"
            disabled
        >
            Previous
        </button>


        <span id="student-page">
            Page 1
        </span>


        <button
            type="button"
            id="student-next"
            class="btn btn-secondary"
            disabled
        >
            Next
        </button>

    </div>


    <!-- Student JavaScript -->
    <script>


        // ==========================================
        // 1. STUDENT PAGINATION STATE
        // ==========================================

        let currentStudentPage = 1;

        let lastStudentPage = 1;

        let studentController = null;

        let studentSearchTimeout = null;



        // ==========================================
        // 2. ESCAPE HTML
        // ==========================================

        function escapeHtml(value) {

            return String(value ?? '').replace(/[&<>"']/g, character => ({

                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'

            })[character]);

        }



        // ==========================================
        // 3. LOAD STUDENTS USING FETCH API
        // ==========================================

        async function loadStudents(page = 1) {

            // Get search input value.
            const search = document
                .querySelector('#student-search')
                .value
                .trim();


            // Abort previous request.
            if (studentController) {

                studentController.abort();

            }


            // Create new AbortController.
            studentController = new AbortController();


            try {

                // Build URL parameters.
                const params = new URLSearchParams({

                    page: page,

                    search: search

                });


                // Build request URL.
                const url = `{{ route('students.data') }}?${params.toString()}`;


                // Send Fetch request.
                const response = await fetch(url, {

                    signal: studentController.signal,

                    headers: {
                        'Accept': 'application/json'
                    }

                });


                // Check whether request was successful.
                if (!response.ok) {

                    throw new Error('Failed to load students.');

                }


                // Convert response to JSON.
                const data = await response.json();


                // Display students.
                const studentTableRows = renderStudents(data);


                document.querySelector('#student-table-body').innerHTML =
                    studentTableRows;


                // Update pagination state.
                currentStudentPage = data.current_page;

                lastStudentPage = data.last_page;


                // Update pagination controls.
                updateStudentPagination(

                    currentStudentPage,

                    lastStudentPage

                );


            } catch (error) {

                // Ignore cancelled requests.
                if (error.name === 'AbortError') {

                    return;

                }


                // Handle genuine errors.
                console.error('Student loading error:', error);


                document.querySelector('#student-table-body').innerHTML = `

                    <tr>

                        <td colspan="6" class="text-center text-danger">

                            Unable to load students. Please try again.

                        </td>

                    </tr>

                `;

            }

        }



        // ==========================================
        // 4. RENDER STUDENTS
        // ==========================================

        function renderStudents(data) {

            let studentTableRows = '';


            // Check whether students exist.
            if (data.students.length === 0) {

                return `

                    <tr>

                        <td colspan="6" class="text-center text-muted">

                            No students found.

                        </td>

                    </tr>

                `;

            }


            // Create a row for each student.
            data.students.forEach(student => {

                studentTableRows += `

                    <tr>

                        <td>${student.id}</td>

                        <td>${escapeHtml(student.name)}</td>

                        <td>${escapeHtml(student.email)}</td>

                        <td>${escapeHtml(student.phone)}</td>

                        <td>${escapeHtml(student.date_of_birth)}</td>

                        <td class="text-end">

                            <a
                                href="/students/${student.id}"
                                class="btn btn-sm btn-info"
                            >
                                View
                            </a>

                            <a
                                href="/students/${student.id}/edit"
                                class="btn btn-sm btn-warning"
                            >
                                Edit
                            </a>

                        </td>

                    </tr>

                `;

            });


            return studentTableRows;

        }



        // ==========================================
        // 5. UPDATE PAGINATION
        // ==========================================

        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {

            const previousButton = document.querySelector(
                '#student-previous'
            );


            const nextButton = document.querySelector(
                '#student-next'
            );


            const pageLabel = document.querySelector(
                '#student-page'
            );


            // Disable Previous on first page.
            previousButton.disabled = currentStudentPage === 1;


            // Disable Next on last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;


            // Display current page.
            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

        }



        // ==========================================
        // 6. INITIAL PAGE LOAD
        // ==========================================

        document.addEventListener('DOMContentLoaded', function() {

            // Load first page of students.
            loadStudents(1);

        });



        // ==========================================
        // 7. NEXT BUTTON
        // ==========================================

        document
            .querySelector('#student-next')
            .addEventListener('click', function() {


                // Check whether another page exists.
                if (currentStudentPage < lastStudentPage) {

                    // Load next page.
                    loadStudents(currentStudentPage + 1);

                }

            });



        // ==========================================
        // 8. PREVIOUS BUTTON
        // ==========================================

        document
            .querySelector('#student-previous')
            .addEventListener('click', function() {


                // Check whether we are beyond page 1.
                if (currentStudentPage > 1) {

                    // Load previous page.
                    loadStudents(currentStudentPage - 1);

                }

            });



        // ==========================================
        // 9. DEBOUNCED STUDENT SEARCH
        // ==========================================

        document
            .querySelector('#student-search')
            .addEventListener('input', function() {


                // Clear previous timer.
                clearTimeout(studentSearchTimeout);


                // Start new timer.
                studentSearchTimeout = setTimeout(() => {


                    // Search always starts from page 1.
                    loadStudents(1);


                }, 400);

            });


    </script>

@endsection
