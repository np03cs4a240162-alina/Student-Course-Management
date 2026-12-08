
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>
<body>

    <h1>Add New Student</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Student Name:</label>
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
            <label for="email">Email:</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="phone">Phone:</label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="address">Address:</label>
            <textarea
                id="address"
                name="address"
            >{{ old('address') }}</textarea>
        </div>

        <br>

        <div>
            <label for="date_of_birth">Date of Birth:</label>
            <input
                type="date"
                id="date_of_birth"
                name="date_of_birth"
                value="{{ old('date_of_birth') }}"
            >
        </div>

        <br>

        <button type="submit">Save Student</button>
    </form>

    <p>
        <a href="{{ route('students.index') }}">Back to Students</a>
    </p>

</body>
</html>
