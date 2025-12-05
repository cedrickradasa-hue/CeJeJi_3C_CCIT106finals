@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Student Dashboard</h4>
                </div>
                <div class="card-body text-center">
                    
                    <h2>Welcome, {{ $student->name }}!</h2>
                    <p class="text-muted">Student ID: {{ $student->student_id }} | Block: {{ $student->block }}</p>

                    <hr>

                    <div class="alert {{ $student->attendance_status == 'Present' ? 'alert-success' : 'alert-danger' }}">
                        <h3>Your Status: {{ $student->attendance_status }}</h3>
                        <p class="mb-0">Date: {{ $student->attendance_date }}</p>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('student.attendance') }}" class="btn btn-info text-white">
                            View Attendance Details
                        </a>
                        
                        <a href="{{ route('logout') }}" class="btn btn-danger ms-2">
                            Logout
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection