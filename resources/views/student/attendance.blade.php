@extends('layouts.app')

@section('title', 'My Attendance Record')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">My Attendance</h3>
                <p class="text-muted small mb-0">Record for {{ $student->name }}</p>
            </div>
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-3">
                <i class="fa fa-arrow-left me-1"></i> Dashboard
            </a>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <table class="table table-bordered align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>Date Recorded</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">{{ \Carbon\Carbon::parse($student->attendance_date)->format('F d, Y') }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary px-3 py-2 rounded-pill">
                                    {{ $student->attendance_status }}
                                </span>
                            </td>
                            <td class="text-muted small">Updated by Teacher</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection