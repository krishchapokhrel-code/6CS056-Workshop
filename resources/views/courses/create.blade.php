@extends('layouts.app')

@section('title', 'Add New Course')

@section('content')

    <h1>Add New Course</h1>

    @include('partials.errors')

    <form action="{{ route('courses.store') }}" method="POST">

        @csrf

        <label>Course Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label>Description:</label>
        <textarea name="description" required>{{ old('description') }}</textarea>
        <br><br>

        <label>Duration (Weeks):</label>
        <input type="number" name="duration" value="{{ old('duration') }}" min="1" required>
        <br><br>

        <label>Fee:</label>
        <input type="number" step="0.01" name="fee" value="{{ old('fee') }}" min="0" required>
        <br><br>

        <label>Difficulty:</label>
        <select name="difficulty" required>
            <option value="">Select Difficulty</option>
            <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        <br><br>

        <label>Active:</label>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
            {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
        <br><br>

        <button type="submit">Save Course</button>

    </form>

    <br>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
