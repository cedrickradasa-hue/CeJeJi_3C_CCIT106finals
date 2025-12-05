@extends('layouts.app')

@section('title', 'Attendance Monitor')

@section('content')

<div class="mb-3">
    <a href="{{ route('teacher.dashboard') }}" class="btn btn-secondary">
        <i class="fa fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

<div class="container py-4">
    <h2 class="fw-bold text-secondary mb-4"><i class="fa fa-calendar-check"></i> Attendance Monitor</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @if($students->isNotEmpty())
                <table class="table table-hover align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Block</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td>{{ $student->student_id }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->block }}</td>
                                <td>{{ $student->attendance_status }}</td>
                                <td>{{ $student->attendance_date }}</td>
                                <td>
                                    <form action="{{ route('teacher.attendance.update', $student->student_id) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm" required>
                                            <option value="">Select</option>
                                            <option value="Present" {{ $student->attendance_status == 'Present' ? 'selected' : '' }}>Present</option>
                                            <option value="Absent" {{ $student->attendance_status == 'Absent' ? 'selected' : '' }}>Absent</option>
                                            <option value="Late" {{ $student->attendance_status == 'Late' ? 'selected' : '' }}>Late</option>
                                            <option value="Excused" {{ $student->attendance_status == 'Excused' ? 'selected' : '' }}>Excused</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No students found.</p>
            @endif
        </div>
    </div>
</div>
@endsection