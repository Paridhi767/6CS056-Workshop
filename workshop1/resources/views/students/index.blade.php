@extends('layouts.app')
@section('title', 'Students')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h1 class="h3 mb-0">Students</h1>

        <a href="{{ route('students.create') }}"
           class="btn btn-primary">
            + Add Student
        </a>

    </div>


    <!-- Student Search -->
    <div class="mb-3">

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


    <!-- Student Table -->
    <div class="table-responsive">

        <table class="table table-striped align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Phone</th>

                    <th>Date of Birth</th>

                    <th class="text-end">Actions</th>

                </tr>

            </thead>


            <tbody id="student-table-body">

                <!-- Students will be loaded using Fetch API -->

            </tbody>

        </table>

    </div>


    <!-- Pagination Controls -->
    <div id="student-pagination"
         class="d-flex justify-content-between align-items-center mt-3">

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

@endsection


@section('scripts')

<script>

    // Pagination state variables

    let currentStudentPage = 1;

    let lastStudentPage = 1;

    let studentController = null;

    let studentSearchTimeout;


    // Get HTML elements

    const studentSearch = document.querySelector('#student-search');

    const studentTableBody = document.querySelector('#student-table-body');

    const previousButton = document.querySelector('#student-previous');

    const nextButton = document.querySelector('#student-next');


    // Escape HTML to prevent unsafe HTML insertion

    function escapeStudentHTML(value) {

        return String(value ?? '').replace(/[&<>"']/g, function(character) {

            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[character];

        });

    }


    // Load students using Fetch API

    async function loadStudents(page = 1) {

        // Abort previous request

        if (studentController) {

            studentController.abort();

        }


        // Create new AbortController

        studentController = new AbortController();


        // Get search value

        const search = studentSearch.value;


        // Build URL parameters

        const params = new URLSearchParams();

        params.append('search', search);

        params.append('page', page);


        // Build request URL

        const url = `{{ route('students.data') }}?${params.toString()}`;


        try {

            // Send Fetch request

            const response = await fetch(url, {

                headers: {
                    'Accept': 'application/json'
                },

                signal: studentController.signal

            });


            // Check response status

            if (!response.ok) {

                throw new Error('Failed to load students.');

            }


            // Convert response to JSON

            const data = await response.json();


            // Render students

            studentTableBody.innerHTML = renderStudents(data);


            // Update pagination state

            currentStudentPage = data.current_page;

            lastStudentPage = data.last_page;


            // Update pagination buttons

            updateStudentPagination(
                currentStudentPage,
                lastStudentPage
            );


        } catch (error) {

            // Ignore cancelled requests

            if (error.name === 'AbortError') {

                return;

            }


            // Handle genuine errors

            console.error('Student loading error:', error);

            studentTableBody.innerHTML = `

                <tr>

                    <td colspan="6"
                        class="text-center text-danger">

                        Unable to load students. Please try again.

                    </td>

                </tr>

            `;

        }

    }


    // Render student table rows

    function renderStudents(data) {

        let studentTableRows = '';


        // Check if students exist

        if (data.students.length === 0) {

            studentTableRows = `

                <tr>

                    <td colspan="6"
                        class="text-center text-muted">

                        No students found.

                    </td>

                </tr>

            `;

            return studentTableRows;

        }


        // Loop through students

        data.students.forEach(student => {

            const id = escapeStudentHTML(student.id);

            const name = escapeStudentHTML(student.name);

            const email = escapeStudentHTML(student.email);

            const phone = escapeStudentHTML(student.phone);

            // Format date as DD Mon YYYY
            const rawDate = student.date_of_birth
                ? String(student.date_of_birth).substring(0, 10)
                : '';

            let formattedDate = '';

            if (rawDate) {

                const dateParts = rawDate.split('-');

                const date = new Date(
                    Number(dateParts[0]),
                    Number(dateParts[1]) - 1,
                    Number(dateParts[2])
                );

                formattedDate = date.toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });

            }


            studentTableRows += `

                <tr>

                    <td>${id}</td>

                    <td>${name}</td>

                    <td>${email}</td>

                    <td>${phone}</td>

                    <td>${escapeStudentHTML(formattedDate)}</td>

                    <td class="text-end">

                        <a href="/students/${id}"
                           class="btn btn-sm btn-info">

                            View

                        </a>


                        <a href="/students/${id}/edit"
                           class="btn btn-sm btn-warning">

                            Edit

                        </a>


                        <form
                            action="/students/${id}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Delete this student?');"
                        >

                            <input
                                type="hidden"
                                name="_token"
                                value="${document.querySelector('meta[name=csrf-token]').content}"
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

        });


        return studentTableRows;

    }


    // Update pagination controls

    function updateStudentPagination(
        currentStudentPage,
        lastStudentPage
    ) {

        // Disable Previous on first page

        previousButton.disabled = currentStudentPage === 1;


        // Disable Next on last page

        nextButton.disabled = currentStudentPage === lastStudentPage;


        // Display current page

        document.querySelector('#student-page').textContent =

            `Page ${currentStudentPage} of ${lastStudentPage}`;

    }


    // Load first page when page opens

    document.addEventListener('DOMContentLoaded', function() {

        loadStudents(1);

    });


    // Next button

    nextButton.addEventListener('click', function() {

        if (currentStudentPage < lastStudentPage) {

            loadStudents(currentStudentPage + 1);

        }

    });


    // Previous button

    previousButton.addEventListener('click', function() {

        if (currentStudentPage > 1) {

            loadStudents(currentStudentPage - 1);

        }

    });


    // Debounced student search

    studentSearch.addEventListener('input', function() {

        // Cancel previous timeout

        clearTimeout(studentSearchTimeout);


        // Start a new timeout

        studentSearchTimeout = setTimeout(function() {

            // Searching always starts from page 1

            loadStudents(1);

        }, 300);

    });

</script>

@endsection