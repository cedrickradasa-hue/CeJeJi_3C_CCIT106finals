@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h1 class="mb-4 fw-bold text-primary">🎓 Student Attendance System</h1>
    <p class="lead mb-5">Manage and view attendance records for BSIT Students (Blocks A–H)</p>

    <div class="d-flex justify-content-center gap-4">
        <a href="{{ url('/teacher/dashboard') }}" class="btn btn-lg btn-primary px-4 shadow-sm">
            👩‍🏫 Teacher Dashboard
        </a>
        <a href="{{ url('/student/dashboard') }}" class="btn btn-lg btn-outline-primary px-4 shadow-sm">
            🧑‍🎓 Student Dashboard
        </a>
    </div>

    <hr class="my-5 w-50 mx-auto">

    <footer class="text-muted small">
        <p>Developed for demonstration purposes — no database connection required.</p>
    </footer>
</div>
@endsection
