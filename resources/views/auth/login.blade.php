@extends('layouts.app')

@section('title', 'Login Portal')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5 col-lg-4">
        
        <div class="card shadow-lg">
            <div class="card-body p-5">
                
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fa fa-lock fa-2x"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Welcome Back</h3>
                    <p class="text-muted small">Please enter your credentials to access.</p>
                </div>

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    
                    <label class="form-label fw-bold small text-uppercase text-muted">Login As</label>
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="role" id="role_teacher" value="teacher" checked>
                            <label class="btn btn-outline-primary w-100 py-2 fw-semibold" for="role_teacher">
                                <i class="fa fa-chalkboard-user me-1"></i> Teacher
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="role" id="role_student" value="student">
                            <label class="btn btn-outline-primary w-100 py-2 fw-semibold" for="role_student">
                                <i class="fa fa-user-graduate me-1"></i> Student
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Username / ID</label>
                        <input type="text" name="username" class="form-control" placeholder=" " required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">
                        Sign In <i class="fa fa-arrow-right ms-2"></i>
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>
@endsection