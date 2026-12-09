@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

    <h1>Edit Course Details</h1>
    
    @include('partials.errors')

    <form action="{{ route('courses.update', $course->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Course Name:</label>
        <input type="text" name="name"
            value="{{ old('name', $course->name) }}" required>
        <br><br>

        <label>Description:</label>
        <textarea name="description" required>{{ old('description', $course->description) }}</textarea>
        <br><br>

        <label>Duration (Weeks):</label>
        <input type="number" name="duration" min="1"
            value="{{ old('duration', $course->duration) }}" required>
        <br><br>

        <label>Fee:</label>
        <input type="number" name="fee" step="0.01" min="0"
            value="{{ old('fee', $course->fee) }}" required>
        <br><br>

        <label>Difficulty:</label>
        <select name="difficulty" required>
            <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
            <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
        </select>
        <br><br>

        <label>Active:</label>
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
            {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
        <br><br>

        <button type="submit">Update Course</button>

    </form>

    <br>

    <a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection

