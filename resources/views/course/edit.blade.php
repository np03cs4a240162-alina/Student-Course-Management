@extends('layouts.app')

@section('content')

<h1>Edit Course</h1>

@if($errors->any())
    <div style="color: red;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('courses.update', $course) }}" method="POST">

    @csrf
    @method('PUT')

    <div>
        <label>Course Name:</label>
        <input type="text" name="name"
            value="{{ old('name', $course->name) }}" required>
    </div>

    <br>

    <div>
        <label>Description:</label>
        <textarea name="description">{{ old('description', $course->description) }}</textarea>
    </div>

    <br>

    <div>
        <label>Duration:</label>
        <input type="text" name="duration"
            value="{{ old('duration', $course->duration) }}" required>
    </div>

    <br>

    <div>
        <label>Fee:</label>
        <input type="number" name="fee" step="0.01"
            value="{{ old('fee', $course->fee) }}" required>
    </div>

    <br>

    <div>
        <label>Difficulty:</label>
        <input type="text" name="difficulty"
            value="{{ old('difficulty', $course->difficulty) }}">
    </div>

    <br>

    <div>
        <label>
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
            Active
        </label>
    </div>

    <br>

    <button type="submit">Update Course</button>

</form>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
