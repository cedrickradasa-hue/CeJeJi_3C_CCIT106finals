@extends('layouts.app')

@section('title', 'Add New Student')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Register Student</h3>
                <p class="text-muted small mb-0">Create a new student record in the database.</p>
            </div>
            <a href="{{ route('teacher.students') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3">
                <i class="fa fa-arrow-left me-1"></i> Back to List
            </a>
        </div>

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                
                <form method="POST" action="{{ route('teacher.students.store') }}">
                    @csrf

                    <h6 class="text-uppercase text-primary fw-bold small mb-4 tracking-wide">
                        <i class="fa fa-user-circle me-2"></i> Student Information
                    </h6>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Student ID Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-id-card"></i></span>
                                <input type="text" name="student_id" class="form-control border-start-0 bg-light ps-0" 
                                       placeholder="e.g. 2023-0001" required autofocus>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-user"></i></span>
                                <input type="text" name="name" class="form-control border-start-0 bg-light ps-0" 
                                       placeholder="e.g. Juan Dela Cruz" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold small text-muted">Block Section</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa fa-layer-group"></i></span>
                            <select name="block" class="form-select border-start-0 bg-light ps-0" required>
                                <option value="" selected disabled>Select Block...</option>
                                @foreach(['A','B','C','D','E','F','G','H'] as $letter)
                                    <option value="{{ $letter }}">{{ $letter }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="border-light my-4">

                    <h6 class="text-uppercase text-success fw-bold small mb-4 tracking-wide">
                        <i class="fa fa-calendar-check me-2"></i> Initial Attendance
                    </h6>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Date Record</label>
                            <input type="date" name="attendance_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Status</label>
                            <select name="attendance_status" class="form-select">
                                <option value="Present" selected>Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Late">Late</option>
                                <option value="Excused">Excused</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                        <a href="{{ route('teacher.students') }}" class="btn btn-light text-muted px-4 fw-bold">Cancel</a>
                        <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">
                            <i class="fa fa-save me-2"></i> Save Record
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<style>
    .tracking-wide { letter-spacing: 1px; }
    .input-group-text { border-color: #f1f5f9; }
    .form-control, .form-select { border-color: #f1f5f9; }
    .form-control:focus, .form-select:focus { border-color: #2563eb; background-color: #fff !important; }
</style>
@endsection