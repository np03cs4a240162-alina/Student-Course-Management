@extends('layouts.app')

@section('content')

<h1>Create Course</h1>

@if($errors->any())
    <div style="color: red;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('courses.store') }}" method="POST">

    @csrf

    <div>
        <label>Course Name:</label>
        <input type="text" name="name"
            value="{{ old('name') }}" required>
    </div>

    <br>

    <div>
        <label>Description:</label>
        <textarea name="description">{{ old('description') }}</textarea>
    </div>

    <br>

    <div>
        <label>Duration:</label>
        <input type="number" name="duration" min="1"
            value="{{ old('duration') }}" required>
    </div>

    <br>

    <div>
        <label>Fee:</label>
        <input type="number" name="fee" step="0.01" min="0"
            value="{{ old('fee') }}" required>
    </div>

    <br>

    <div>
        <label>Difficulty:</label>
        <select name="difficulty" required>
            <option value="">Select difficulty</option>
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty') === $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <div>
        <label>
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active') ? 'checked' : '' }}>
            Active
        </label>
    </div>

    <br>

    <button type="submit">Save Course</button>

</form>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection