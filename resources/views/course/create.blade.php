
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
</head>
<body>
    <h1>Create Course</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Course Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="description">Description:</label>
            <textarea
                id="description"
                name="description"
            >{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label for="duration">Duration (weeks):</label>
            <input
                type="number"
                id="duration"
                name="duration"
                min="1"
                value="{{ old('duration') }}"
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
                value="{{ old('fee') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="difficulty">Difficulty:</label>
            <select id="difficulty" name="difficulty" required>
                <option value="">Select difficulty</option>
                <option value="Easy" @selected(old('difficulty') === 'Easy')>Easy</option>
                <option value="Medium" @selected(old('difficulty') === 'Medium')>Medium</option>
                <option value="Hard" @selected(old('difficulty') === 'Hard')>Hard</option>
            </select>
        </div>

        <br>

        <div>
            <label for="is_active">Status:</label>
            <select id="is_active" name="is_active" required>
                <option value="1" @selected(old('is_active', '1') == '1')>Active</option>
                <option value="0" @selected(old('is_active') === '0')>Inactive</option>
            </select>
        </div>

        <br>

        <button type="submit">Save Course</button>
    </form>

    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</body>
</html>
