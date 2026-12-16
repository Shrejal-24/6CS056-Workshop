@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h2>Students</h2>

    <p>
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </p>

    <p>
        <a href="{{ route('students.create') }}">Create Student</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body"></tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>Previous</button>
        <span id="student-page">Page 1 of 1</span>
        <button type="button" id="student-next" disabled>Next</button>
    </div>

    <script>
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentPreviousButton = document.querySelector('#student-previous');
        const studentNextButton = document.querySelector('#student-next');
        const studentPage = document.querySelector('#student-page');

        const studentDataUrl = @json(route('students.data'));
        const studentShowUrlTemplate = @json(route('students.show', ['student' => '__STUDENT__']));
        const studentEditUrlTemplate = @json(route('students.edit', ['student' => '__STUDENT__']));
        const studentDeleteUrlTemplate = @json(route('students.destroy', ['student' => '__STUDENT__']));
        const studentCsrfToken = @json(csrf_token());

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function studentUrl(template, id) {
            return template.replace('__STUDENT__', encodeURIComponent(String(id)));
        }

        function buildStudentRow(student) {
            const row = document.createElement('tr');

            [
                student.id,
                student.name,
                student.email,
                student.phone,
            ].forEach(function (value) {
                const cell = document.createElement('td');
                cell.textContent = value ?? '';
                row.appendChild(cell);
            });

            const actions = document.createElement('td');

            const viewLink = document.createElement('a');
            viewLink.href = studentUrl(studentShowUrlTemplate, student.id);
            viewLink.textContent = 'View';
            actions.appendChild(viewLink);
            actions.appendChild(document.createTextNode(' '));

            const editLink = document.createElement('a');
            editLink.href = studentUrl(studentEditUrlTemplate, student.id);
            editLink.textContent = 'Edit';
            actions.appendChild(editLink);
            actions.appendChild(document.createTextNode(' '));

            const deleteForm = document.createElement('form');
            deleteForm.action = studentUrl(studentDeleteUrlTemplate, student.id);
            deleteForm.method = 'POST';
            deleteForm.style.display = 'inline';
            deleteForm.addEventListener('submit', function (event) {
                if (!window.confirm('Are you sure you want to delete this student?')) {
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
            tokenInput.value = studentCsrfToken;
            deleteForm.appendChild(tokenInput);

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.textContent = 'Delete';
            deleteForm.appendChild(deleteButton);

            actions.appendChild(deleteForm);
            row.appendChild(actions);

            return row;
        }

        function renderStudentMessage(message) {
            studentTableBody.textContent = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 5;
            cell.textContent = message;
            row.appendChild(cell);

            studentTableBody.appendChild(row);
        }

        function renderStudents(data) {
            const students = Array.isArray(data.students) ? data.students : [];

            if (students.length === 0) {
                renderStudentMessage('No students found.');
                return;
            }

            studentTableBody.textContent = '';

            const fragment = document.createDocumentFragment();

            students.forEach(function (student) {
                fragment.appendChild(buildStudentRow(student));
            });

            studentTableBody.appendChild(fragment);
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            studentPreviousButton.disabled = currentStudentPage <= 1;
            studentNextButton.disabled = currentStudentPage >= lastStudentPage;
            studentPage.textContent = 'Page ' + currentStudentPage + ' of ' + lastStudentPage;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;

            const params = new URLSearchParams();
            params.set('page', String(page));

            const search = studentSearchInput.value.trim();

            if (search !== '') {
                params.set('search', search);
            }

            try {
                const response = await fetch(studentDataUrl + '?' + params.toString(), {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error('Student data request failed with status ' + response.status + '.');
                }

                const data = await response.json();

                if (studentController !== controller) {
                    return;
                }

                currentStudentPage = Number(data.current_page) || 1;
                lastStudentPage = Number(data.last_page) || 1;

                renderStudents(data);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                if (studentController !== controller) {
                    return;
                }

                console.error('Student data request failed:', error);
                renderStudentMessage('Unable to load students. Please try again.');
            }
        }

        studentNextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                clearTimeout(studentSearchTimeout);
                loadStudents(currentStudentPage + 1);
            }
        });

        studentPreviousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                clearTimeout(studentSearchTimeout);
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>
@endsection
