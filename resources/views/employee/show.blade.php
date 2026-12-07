@extends('layouts.app')

@section('content')
    <div class="container-sm my-5">
        <div class="row justify-content-center">
            <div class="p-5 bg-light rounded-3 col-xl-4 border">
                <div class="mb-3 text-center">
                    <i class="bi-person-circle fs-1"></i>
                    <h4>Detail Employee</h4>
                </div>
                <hr>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">First Name</label>
                        <h5>{{ $employee->firstname }}</h5>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Last Name</label>
                        <h5>{{ $employee->lastname }}</h5>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Email</label>
                        <h5>{{ $employee->email }}</h5>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Age</label>
                        <h5>{{ $employee->age }}</h5>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Position</label>
                        <h5>{{ $employee->position->name }}</h5>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Curriculum Vitae (CV)</label>

                        @if ($employee->cv_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($employee->cv_file))
                            <div class="border rounded p-3 bg-white">
                                <p class="mb-3">
                                    <i class="bi-file-earmark-pdf text-danger me-2"></i>
                                    CV tersedia
                                </p>

                                <div class="d-grid gap-2">
                                    <a href="{{ asset('storage/' . $employee->cv_file) }}"
                                        target="_blank"
                                        class="btn btn-outline-primary">
                                        <i class="bi-eye me-2"></i> View CV
                                    </a>

                                    <a href="{{ asset('storage/' . $employee->cv_file) }}"
                                        download
                                        class="btn btn-dark">
                                        <i class="bi-download me-2"></i> Download CV
                                    </a>
                                </div>
                            </div>
                        @else
                            <p class="text-muted">
                                <i class="bi-exclamation-circle me-2"></i>
                                No CV uploaded.
                            </p>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12 d-grid">
                        <a href="{{ route('employees.index') }}"
                            class="btn btn-outline-dark btn-lg mt-3">
                            <i class="bi-arrow-left-circle me-2"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
