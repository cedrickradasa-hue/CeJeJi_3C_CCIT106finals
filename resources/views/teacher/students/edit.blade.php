@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="mb-3">
    <a href="{{ route('teacher.students') }}" class="btn btn-secondary">
        <i class="fa fa-arrow-left"></i> Back to Student List
    </a>
</div>

<div class="container py-4">
    <h2 class="mb-4 text-primary">Edit Student</h2>

    <form method="POST" action="{{ route('teacher.students.update', $student->student_id) }}">
        @csrf
        
        <div class="mb-3">
            <label for="student_id" class="form-label">Student ID</label>
            <input type="text" id="student_id" name="student_id" class="form-control" 
                value="{{ $student->student_id }}" readonly>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" 
                value="{{ $student->name }}" required>
        </div>

        <div class="mb-3">
            <label for="block" class="form-label">Block</label>
            <select id="block" name="block" class="form-select" required>
                @foreach(['A','B','C','D','E','F','G','H'] as $b)
                    <option value="{{ $b }}" {{ $student->block == $b ? 'selected' : '' }}>
                        BSIT {{ $b }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('teacher.students') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-warning">Update Student</button>
        </div>
    </form>
</div>
@endsection