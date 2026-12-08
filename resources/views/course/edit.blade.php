
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Course Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $course->name) }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="description">Description:</label>
            <textarea
                id="description"
                name="description"
            >{{ old('description', $course->description) }}</textarea>
        </div>

        <br>

        <div>
            <label for="duration">Duration (weeks):</label>
            <input
                type="number"
                id="duration"
                name="duration"
                min="1"
                value="{{ old('duration', $course->duration) }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="fee">Fee:</label>
            <input
                type="number"
                id="fee"
                name="fee"
                min="0"
                step="0.01"
                value="{{ old('fee', $course->fee) }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="difficulty">Difficulty:</label>
            <select id="difficulty" name="difficulty" required>
                <option value="Easy" @selected(old('difficulty', $course->difficulty) === 'Easy')>Easy</option>
                <option value="Medium" @selected(old('difficulty', $course->difficulty) === 'Medium')>Medium</option>
                <option value="Hard" @selected(old('difficulty', $course->difficulty) === 'Hard')>Hard</option>
            </select>
        </div>

        <br>

        <div>
            <label for="is_active">Status:</label>
            <select id="is_active" name="is_active" required>
                <option value="1" @selected((string) old('is_active', (int) $course->is_active) === '1')>Active</option>
                <option value="0" @selected((string) old('is_active', (int) $course->is_active) === '0')>Inactive</option>
            </select>
        </div>

        <br>

        <button type="submit">Update Course</button>
    </form>

    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</body>
</html>
