@extends('layouts.app')

@section('content')

<h1>Courses</h1>
<a href="{{ route('courses.create') }}" class="btn">Create Course</a>

<div class="form-group">
    <label for="course-search">Search Courses</label>
    <input type="search" id="course-search" placeholder="Search by course name...">
</div>

<p id="course-error" style="color: red;"></p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>Rs. {{ number_format($course->fee, 2, '.', '') }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">No courses found.</td></tr>
        @endforelse
    </tbody>
</table>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const courseError = document.querySelector('#course-error');
const csrfToken = @json(csrf_token());
const searchUrl = @json(route('courses.search'));

let searchTimeout;
let courseController = null;

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

function buildTableRow(course) {
    return `
        <tr>
            <td>${course.id}</td>
            <td>${escapeHtml(course.name)}</td>
            <td>${course.duration}</td>
            <td>Rs. ${Number(course.fee).toFixed(2)}</td>
            <td>${escapeHtml(course.difficulty)}</td>
            <td>
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
                <form action="/courses/${course.id}" method="POST" style="display:inline"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>`;
}

async function searchCourses(search) {
    if (courseController) courseController.abort();
    courseController = new AbortController();

    try {
        const params = new URLSearchParams({ search });
        const response = await fetch(`${searchUrl}?${params}`, {
            headers: { 'Accept': 'application/json' },
            signal: courseController.signal
        });

        if (!response.ok) throw new Error(`Server error ${response.status}`);

        const courses = await response.json();

        courseResults.innerHTML = courses.length
            ? courses.map(buildTableRow).join('')
            : '<tr><td colspan="6">No courses found.</td></tr>';

        courseError.textContent = '';
    } catch (error) {
        if (error.name === 'AbortError') return;
        courseError.textContent = 'Could not search courses. Please try again.';
        console.error(error);
    }
}

searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => searchCourses(this.value), 300);
});
</script>

@endsection