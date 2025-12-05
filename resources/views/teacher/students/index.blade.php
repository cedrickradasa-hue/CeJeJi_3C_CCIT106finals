@extends('layouts.app')

@section('title', 'Student List')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-0">Student Records</h3>
        <span class="text-muted small">Total Students: {{ $students->count() }}</span>
    </div>
    <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa fa-arrow-left me-1"></i> Dashboard
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        
        <div class="row g-3 mb-4">
            <div class="col-md-8">
                <form method="GET" action="{{ route('teacher.students') }}">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted ps-3">
                            <i class="fa fa-search"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" 
                               placeholder="Search by Student ID..." value="{{ request('search') }}">
                        <button class="btn btn-primary px-4" type="submit">Search</button>
                    </div>
                </form>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('teacher.students.create') }}" class="btn btn-primary w-100 w-md-auto shadow-sm">
                    <i class="fa fa-plus me-2"></i> Add New Student
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-3 text-secondary text-uppercase small fw-bold">ID Number</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold">Full Name</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold">Block</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold">Attendance</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold">Last Updated</th>
                        <th class="py-3 text-end pe-3 text-secondary text-uppercase small fw-bold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="ps-3 fw-bold text-primary">{{ $student->student_id }}</td>
                            <td class="fw-semibold text-dark">{{ $student->name }}</td>
                            <td><span class="badge bg-light text-dark border border-secondary-subtle">{{ $student->block }}</span></td>
                            
                            <td>
                                @if($student->attendance_status == 'Present')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                        <i class="fa fa-check-circle me-1"></i> Present
                                    </span>
                                @elseif($student->attendance_status == 'Absent')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                                        <i class="fa fa-times-circle me-1"></i> Absent
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill">
                                        {{ $student->attendance_status }}
                                    </span>
                                @endif
                            </td>
                            
                            <td class="text-muted small">
                                {{ \Carbon\Carbon::parse($student->attendance_date)->format('M d, Y') }}
                            </td>

                            <td class="text-end pe-3">
                                <a href="{{ route('teacher.students.edit', $student->student_id) }}" class="btn btn-light btn-sm text-primary me-1" title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('teacher.students.delete', $student->student_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this student?');">
                                    @csrf
                                    <button type="submit" class="btn btn-light btn-sm text-danger" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="mb-2"><i class="fa fa-folder-open fa-3x opacity-25"></i></div>
                                No students found. Try searching a different ID or add a new one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection