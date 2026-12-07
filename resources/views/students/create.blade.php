
<!DOCTYPE html>
<html>
<head>
    <title>Add New Student</title>
</head>
<body>

    <h1>Add New Student</h1>

    {{-- Display Laravel validation errors --}}
    @if ($errors->any())
        <div style="color: red;">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST" novalidate>

        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}">
        <br><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone') }}">
        <br><br>

        <label>Address:</label>
        <textarea name="address">{{ old('address') }}</textarea>
        <br><br>

        <label>Date of Birth:</label>
        <input type="date" name="date_of_birth"
               value="{{ old('date_of_birth') }}">
        <br><br>

        <button type="submit">Save Student</button>

    </form>

    <br>

    <a href="{{ route('students.index') }}">Back to Students</a>

</body>
</html>
