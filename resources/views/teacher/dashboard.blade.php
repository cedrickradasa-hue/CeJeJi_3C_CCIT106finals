@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="text-center mb-4">
    <h2 class="fw-bold text-primary"><i class="fa fa-chalkboard-teacher"></i> Teacher Dashboard</h2>
    <p class="text-muted">Welcome! Manage student records and monitor attendance here.</p>
</div>

<div class="row justify-content-center">
    <!-- Manage Students -->
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm text-center p-3 h-100 card-hover">
            <div class="card-body">
                <div class="icon mb-3"><i class="fa fa-users fa-3x text-primary"></i></div>
                <h5 class="fw-bold">Manage Students</h5>
                <p class="text-muted small">Add, edit, delete, or view student details.</p>
                <a href="{{ route('teacher.students') }}" class="btn btn-primary btn-sm mt-2">
                    <i class="fa fa-arrow-right"></i> Open
                </a>
            </div>
        </div>
    </div>

    <!-- Attendance Monitor -->
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm text-center p-3 h-100 card-hover">
            <div class="card-body">
                <div class="icon mb-3"><i class="fa fa-calendar-check fa-3x text-success"></i></div>
                <h5 class="fw-bold">Attendance Monitor</h5>
                <p class="text-muted small">View student attendance records and update status.</p>
                <a href="{{ route('teacher.attendance') }}" class="btn btn-success btn-sm mt-2">
                    <i class="fa fa-eye"></i> Open
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.card-hover { transition: all 0.2s ease-in-out; }
.card-hover:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
</style>
@endsection
