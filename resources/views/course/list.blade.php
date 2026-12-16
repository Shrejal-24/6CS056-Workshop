@extends('layouts.app')

@section('title', 'Courses')
@section('page-heading', 'Courses')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Courses</h2>
            <p class="mt-1 text-sm text-muted">Search and manage courses you can access. Administrators see every course; regular users see their own.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Create Course
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header">
            <div class="w-full sm:max-w-md">
                <label for="course-search" class="form-label">Search Courses</label>
                <div class="search-field">
                    <svg class="search-field-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    <input type="search" id="course-search" class="form-input search-input" placeholder="Search by course name..." autocomplete="off">
                </div>
            </div>
            <span id="course-loading-indicator" class="pagination-loading hidden" aria-hidden="true">
                <span class="spinner text-brand-600"></span> Loading&hellip;
            </span>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Duration (weeks)</th>
                        <th scope="col">Fee</th>
                        <th scope="col">Difficulty</th>
                        <th scope="col">Active Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr>
                            <td class="cell-id">{{ $course->id }}</td>
                            <td class="cell-strong">{{ $course->name }}</td>
                            <td class="cell-number">{{ $course->duration }}</td>
                            <td class="cell-number">{{ number_format($course->fee, 2) }}</td>
                            <td>
                                <span class="badge {{ $course->difficulty === 'Easy' ? 'badge-success' : ($course->difficulty === 'Hard' ? 'badge-danger' : 'badge-warning') }}">{{ $course->difficulty }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $course->is_active ? 'badge-success' : 'badge-muted' }}"><span class="badge-dot"></span>{{ $course->is_active ? 'Active' : 'Inactive' }}</span>
                            </td>
                            <td class="cell-actions">
                                <div class="actions">
                                    <a href="{{ route('courses.show', $course) }}" class="action-link action-link-view">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="action-link action-link-edit">Edit</a>
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" class="action-form" onsubmit="return confirm('Are you sure you want to delete this course?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-link action-link-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-state-cell">
                                <div class="table-state">
                                    <span class="table-state-icon" aria-hidden="true">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3-.512v14.25A8.989 8.989 0 0 0 18 18a8.966 8.966 0 0 0-6-2.292m0-14.25v14.25" /></svg>
                                    </span>
                                    <p class="table-state-title">No courses found.</p>
                                    <p class="table-state-text">Try a different search, or create a new course.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseLoadingIndicator = document.querySelector('#course-loading-indicator');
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

        function setCourseLoading(isLoading) {
            if (courseLoadingIndicator) {
                courseLoadingIndicator.classList.toggle('hidden', !isLoading);
            }
        }

        function buildCell(value, className) {
            const cell = document.createElement('td');
            if (className) cell.className = className;
            cell.textContent = value ?? '';
            return cell;
        }

        function formatFee(fee) {
            const amount = Number(fee);
            return Number.isFinite(amount) ? amount.toFixed(2) : '0.00';
        }

        function buildCourseBadge(text, kind) {
            const badge = document.createElement('span');
            badge.className = 'badge ' + kind;
            badge.textContent = text;
            return badge;
        }

        function buildTableRow(course) {
            const row = document.createElement('tr');

            row.appendChild(buildCell(course.id, 'cell-id'));
            row.appendChild(buildCell(course.name, 'cell-strong'));
            row.appendChild(buildCell(course.duration, 'cell-number'));
            row.appendChild(buildCell(formatFee(course.fee), 'cell-number'));

            const difficultyCell = document.createElement('td');
            const difficultyKind = course.difficulty === 'Easy'
                ? 'badge-success'
                : (course.difficulty === 'Hard' ? 'badge-danger' : 'badge-warning');
            difficultyCell.appendChild(buildCourseBadge(course.difficulty ?? '', difficultyKind));
            row.appendChild(difficultyCell);

            const statusCell = document.createElement('td');
            statusCell.appendChild(buildCourseBadge(
                course.is_active ? 'Active' : 'Inactive',
                course.is_active ? 'badge-success' : 'badge-muted'
            ));
            row.appendChild(statusCell);

            const actions = document.createElement('td');
            actions.className = 'cell-actions';
            const actionsWrapper = document.createElement('div');
            actionsWrapper.className = 'actions';

            const viewLink = document.createElement('a');
            viewLink.href = courseUrl(courseShowUrlTemplate, course.id);
            viewLink.className = 'action-link action-link-view';
            viewLink.textContent = 'View';
            actionsWrapper.appendChild(viewLink);

            const editLink = document.createElement('a');
            editLink.href = courseUrl(courseEditUrlTemplate, course.id);
            editLink.className = 'action-link action-link-edit';
            editLink.textContent = 'Edit';
            actionsWrapper.appendChild(editLink);

            const deleteForm = document.createElement('form');
            deleteForm.action = courseUrl(courseDeleteUrlTemplate, course.id);
            deleteForm.method = 'POST';
            deleteForm.className = 'action-form';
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
            deleteButton.className = 'action-link action-link-delete';
            deleteButton.textContent = 'Delete';
            deleteForm.appendChild(deleteButton);

            actionsWrapper.appendChild(deleteForm);
            actions.appendChild(actionsWrapper);
            row.appendChild(actions);

            return row;
        }

        function renderCourseMessage(message, kind = 'empty') {
            courseResults.textContent = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.className = 'table-state-cell';

            const state = document.createElement('div');
            state.className = 'table-state' + (kind === 'error' ? ' table-state-error' : '');

            const icon = document.createElement('span');
            icon.className = 'table-state-icon';
            icon.setAttribute('aria-hidden', 'true');
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('class', 'h-6 w-6');
            svg.setAttribute('fill', 'none');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('stroke-width', '1.6');
            svg.setAttribute('stroke', 'currentColor');
            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('stroke-linecap', 'round');
            path.setAttribute('stroke-linejoin', 'round');
            path.setAttribute('d', kind === 'error'
                ? 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z'
                : kind === 'loading'
                    ? 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z'
                    : 'M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3-.512v14.25A8.989 8.989 0 0 0 18 18a8.966 8.966 0 0 0-6-2.292m0-14.25v14.25');
            svg.appendChild(path);
            icon.appendChild(svg);
            state.appendChild(icon);

            const title = document.createElement('p');
            title.className = 'table-state-title';
            // Exact messages preserved: "No courses found." /
            // "Unable to search courses. Please try again."
            title.textContent = message;
            state.appendChild(title);

            if (kind === 'empty') {
                const hint = document.createElement('p');
                hint.className = 'table-state-text';
                hint.textContent = 'Try a different search, or create a new course.';
                state.appendChild(hint);
            }

            cell.appendChild(state);
            row.appendChild(cell);
            courseResults.appendChild(row);
        }

        function renderCourseResults(courses) {
            if (!Array.isArray(courses) || courses.length === 0) {
                renderCourseMessage('No courses found.', 'empty');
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

            setCourseLoading(true);
            renderCourseMessage('Loading courses…', 'loading');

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
                renderCourseMessage('Unable to search courses. Please try again.', 'error');
            } finally {
                if (courseSearchController === controller) {
                    setCourseLoading(false);
                }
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
