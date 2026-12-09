
@extends('layouts.app')

@section('title', 'Course Management')

@section('content')

    <h1>Course Management System</h1>

    <h2>All Courses</h2>

    <a href="{{ route('courses.create') }}">Add New Course</a>

    <br><br>

    @include('partials.errors')

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Duration (Weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </td>

                    <td>
                        <a href="{{ route('courses.show', $course->id) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('courses.destroy', $course->id) }}"
                              method="POST"
                              style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Are you sure you want to delete this course?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
