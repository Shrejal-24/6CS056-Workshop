@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h2>Courses</h2>

    <p>
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </p>

    <p>
        <a href="{{ route('courses.create') }}">Create Course</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration (weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this course?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchUrl = @json(route('courses.search'));
        const courseShowUrlTemplate = @json(route('courses.show', ['course' => '__COURSE__']));
        const courseEditUrlTemplate = @json(route('courses.edit', ['course' => '__COURSE__']));
        const courseDeleteUrlTemplate = @json(route('courses.destroy', ['course' => '__COURSE__']));
        const courseCsrfToken = @json(csrf_token());

        let searchTimeout;
        let courseSearchController = null;

        function courseUrl(template, id) {
            return template.replace('__COURSE__', encodeURIComponent(String(id)));
        }

        function buildCell(value) {
            const cell = document.createElement('td');
            cell.textContent = value ?? '';
            return cell;
        }

        function formatFee(fee) {
            const amount = Number(fee);
            return Number.isFinite(amount) ? amount.toFixed(2) : '0.00';
        }

        function buildTableRow(course) {
            const row = document.createElement('tr');

            [
                course.id,
                course.name,
                course.duration,
                formatFee(course.fee),
                course.difficulty,
                course.is_active ? 'Active' : 'Inactive',
            ].forEach(function (value) {
                row.appendChild(buildCell(value));
            });

            const actions = document.createElement('td');

            const viewLink = document.createElement('a');
            viewLink.href = courseUrl(courseShowUrlTemplate, course.id);
            viewLink.textContent = 'View';
            actions.appendChild(viewLink);
            actions.appendChild(document.createTextNode(' '));

            const editLink = document.createElement('a');
            editLink.href = courseUrl(courseEditUrlTemplate, course.id);
            editLink.textContent = 'Edit';
            actions.appendChild(editLink);
            actions.appendChild(document.createTextNode(' '));

            const deleteForm = document.createElement('form');
            deleteForm.action = courseUrl(courseDeleteUrlTemplate, course.id);
            deleteForm.method = 'POST';
            deleteForm.style.display = 'inline';
            deleteForm.addEventListener('submit', function (event) {
                if (!window.confirm('Are you sure you want to delete this course?')) {
                    event.preventDefault();
                }
            });

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            deleteForm.appendChild(methodInput);

            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = courseCsrfToken;
            deleteForm.appendChild(tokenInput);

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.textContent = 'Delete';
            deleteForm.appendChild(deleteButton);

            actions.appendChild(deleteForm);
            row.appendChild(actions);

            return row;
        }

        function renderCourseMessage(message) {
            courseResults.textContent = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.textContent = message;
            row.appendChild(cell);

            courseResults.appendChild(row);
        }

        function renderCourseResults(courses) {
            if (!Array.isArray(courses) || courses.length === 0) {
                renderCourseMessage('No courses found.');
                return;
            }

            courseResults.textContent = '';

            const fragment = document.createDocumentFragment();

            courses.forEach(function (course) {
                fragment.appendChild(buildTableRow(course));
            });

            courseResults.appendChild(fragment);
        }

        async function searchCourses(search) {
            if (courseSearchController) {
                courseSearchController.abort();
            }

            const controller = new AbortController();
            courseSearchController = controller;

            const params = new URLSearchParams();
            params.set('search', search);

            try {
                const response = await fetch(courseSearchUrl + '?' + params.toString(), {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error('Course search failed with status ' + response.status + '.');
                }

                const courses = await response.json();

                if (courseSearchController !== controller) {
                    return;
                }

                renderCourseResults(courses);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                if (courseSearchController !== controller) {
                    return;
                }

                console.error('Course search failed:', error);
                renderCourseMessage('Unable to search courses. Please try again.');
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                searchCourses(searchInput.value.trim());
            }, 300);
        });
    </script>
@endsection
