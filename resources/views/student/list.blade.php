@extends('layouts.app')

@section('title', 'Students')
@section('page-heading', 'Students')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Students</h2>
            <p class="mt-1 text-sm text-muted">Search and manage student records. Results are loaded and refreshed without reloading the page.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Create Student
        </a>
    </div>

    <p id="student-status" class="sr-only" aria-live="polite"></p>

    <div class="card overflow-hidden">
        <div class="card-header">
            <div class="w-full sm:max-w-md">
                <label for="student-search" class="form-label">Search Students</label>
                <div class="search-field">
                    <svg class="search-field-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    <input type="search" id="student-search" class="form-input search-input" placeholder="Search students..." autocomplete="off">
                </div>
                <p class="form-help">Search by name, email or phone.</p>
            </div>
            <span id="student-loading-indicator" class="pagination-loading hidden" aria-hidden="true">
                <span class="spinner text-brand-600"></span> Loading&hellip;
            </span>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">S.N.</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div id="student-pagination" class="pagination-bar">
            <button type="button" id="student-previous" class="pagination-btn" disabled>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15.75 19.5-7.5-7.5 7.5-7.5" /></svg>
                Previous
            </button>
            <span id="student-page" class="pagination-page">Page 1 of 1</span>
            <button type="button" id="student-next" class="pagination-btn" disabled>
                Next
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </button>
        </div>
    </div>

    <script>
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentPreviousButton = document.querySelector('#student-previous');
        const studentNextButton = document.querySelector('#student-next');
        const studentPage = document.querySelector('#student-page');
        const studentLoadingIndicator = document.querySelector('#student-loading-indicator');
        const studentStatus = document.querySelector('#student-status');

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

        function setStudentLoading(isLoading) {
            if (studentLoadingIndicator) {
                studentLoadingIndicator.classList.toggle('hidden', !isLoading);
            }
        }

        function buildStudentMessageIcon(kind) {
            const wrapper = document.createElement('span');
            wrapper.className = 'table-state-icon';
            wrapper.setAttribute('aria-hidden', 'true');
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('class', 'h-6 w-6');
            svg.setAttribute('fill', 'none');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('stroke-width', '1.6');
            svg.setAttribute('stroke', 'currentColor');
            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('stroke-linecap', 'round');
            path.setAttribute('stroke-linejoin', 'round');
            path.setAttribute(
                'd',
                kind === 'error'
                    ? 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z'
                    : kind === 'loading'
                        ? 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z'
                        : 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z'
            );
            svg.appendChild(path);
            wrapper.appendChild(svg);
            return wrapper;
        }

        function buildStudentRow(student, serialNumber) {
            const row = document.createElement('tr');
            // Actual database ID is used only for View/Edit/Delete URLs below.
            // The first column shows a sequential serial number, never the DB ID.
            row.dataset.studentId = student.id;

            const serialCell = document.createElement('td');
            serialCell.className = 'cell-id';
            serialCell.textContent = serialNumber;
            row.appendChild(serialCell);

            const nameCell = document.createElement('td');
            const nameWrapper = document.createElement('div');
            nameWrapper.className = 'student-cell';
            const avatar = document.createElement('span');
            avatar.className = 'avatar-initials avatar-initials-sm';
            avatar.setAttribute('aria-hidden', 'true');
            const initials = String(student.name ?? '')
                .trim()
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map(function (part) { return part.charAt(0).toUpperCase(); })
                .join('');
            avatar.textContent = initials || '?';
            const nameText = document.createElement('span');
            nameText.className = 'student-name';
            nameText.textContent = student.name ?? '';
            nameWrapper.appendChild(avatar);
            nameWrapper.appendChild(nameText);
            nameCell.appendChild(nameWrapper);
            row.appendChild(nameCell);

            [student.email, student.phone].forEach(function (value) {
                const cell = document.createElement('td');
                cell.className = 'cell-muted';
                cell.textContent = value ?? '';
                row.appendChild(cell);
            });

            const actions = document.createElement('td');
            actions.className = 'cell-actions';
            const actionsWrapper = document.createElement('div');
            actionsWrapper.className = 'actions';

            const viewLink = document.createElement('a');
            viewLink.href = studentUrl(studentShowUrlTemplate, student.id);
            viewLink.className = 'action-link action-link-view';
            viewLink.textContent = 'View';
            actionsWrapper.appendChild(viewLink);

            const editLink = document.createElement('a');
            editLink.href = studentUrl(studentEditUrlTemplate, student.id);
            editLink.className = 'action-link action-link-edit';
            editLink.textContent = 'Edit';
            actionsWrapper.appendChild(editLink);

            const deleteForm = document.createElement('form');
            deleteForm.action = studentUrl(studentDeleteUrlTemplate, student.id);
            deleteForm.method = 'POST';
            deleteForm.className = 'action-form';
            deleteForm.addEventListener('submit', async function (event) {
                event.preventDefault();

                if (!window.confirm('Are you sure you want to delete this student?')) {
                    return;
                }

                await deleteStudent(deleteForm.action, deleteButton);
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
            deleteButton.className = 'action-link action-link-delete';
            deleteButton.textContent = 'Delete';
            deleteForm.appendChild(deleteButton);

            actionsWrapper.appendChild(deleteForm);
            actions.appendChild(actionsWrapper);
            row.appendChild(actions);

            return row;
        }

        async function deleteStudent(url, deleteButton) {
            const originalText = deleteButton.textContent;
            deleteButton.disabled = true;
            deleteButton.textContent = 'Deleting…';

            try {
                const body = new URLSearchParams();
                body.set('_method', 'DELETE');
                body.set('_token', studentCsrfToken);

                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: body,
                });

                if (!response.ok) {
                    throw new Error('Student delete failed with status ' + response.status + '.');
                }

                // Reload the current page through the existing Fetch flow.
                // Numbering is recomputed from the (clamped) current page, so
                // it adjusts automatically. If this was the last row of the
                // last page, the server clamps to the previous page.
                await loadStudents(currentStudentPage);

                if (studentStatus) {
                    studentStatus.textContent = 'Student deleted successfully.';
                }
            } catch (error) {
                if (studentStatus) {
                    studentStatus.textContent = 'Unable to delete this student. Please try again.';
                }
                renderStudentMessage('Unable to delete this student. Please try again.', 'error');
            } finally {
                deleteButton.disabled = false;
                deleteButton.textContent = originalText;
            }
        }

        function renderStudentMessage(message, kind = 'empty') {
            studentTableBody.textContent = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 5;
            cell.className = 'table-state-cell';

            const state = document.createElement('div');
            state.className = 'table-state' + (kind === 'error' ? ' table-state-error' : '');
            state.appendChild(buildStudentMessageIcon(kind));

            const title = document.createElement('p');
            title.className = 'table-state-title';
            // Exact messages preserved: "No students found." /
            // "Unable to load students. Please try again." (and delete error).
            title.textContent = message;
            state.appendChild(title);

            if (kind === 'empty') {
                const hint = document.createElement('p');
                hint.className = 'table-state-text';
                hint.textContent = 'Try a different search, or create a new student.';
                state.appendChild(hint);
            }

            cell.appendChild(state);
            row.appendChild(cell);
            studentTableBody.appendChild(row);
        }

        function renderStudents(data) {
            const students = Array.isArray(data.students) ? data.students : [];

            if (students.length === 0) {
                renderStudentMessage('No students found.', 'empty');
                return;
            }

            studentTableBody.textContent = '';

            const perPage = Number(data.per_page) || 10;
            const currentPage = Number(data.current_page) || 1;
            const offset = (currentPage - 1) * perPage;

            const fragment = document.createDocumentFragment();

            students.forEach(function (student, index) {
                // Sequential numbering across pages: page 1 -> 1..10, page 2 -> 11..20.
                // Search requests page 1, so numbering restarts at 1 for filtered results.
                fragment.appendChild(buildStudentRow(student, offset + index + 1));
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

            setStudentLoading(true);
            renderStudentMessage('Loading students…', 'loading');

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

                const students = Array.isArray(data.students) ? data.students : [];

                // Safety net for an emptied page (e.g. after deletion): the
                // server already clamps current_page to last_page, but if an
                // empty later page is ever returned, step back one page.
                if (students.length === 0 && currentStudentPage > 1) {
                    await loadStudents(currentStudentPage - 1);
                    return;
                }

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
                renderStudentMessage('Unable to load students. Please try again.', 'error');
            } finally {
                if (studentController === controller) {
                    setStudentLoading(false);
                }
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
