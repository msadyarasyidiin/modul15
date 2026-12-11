@extends('layouts.app')

@section('content')
<div class="container-sm mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="p-5 bg-light rounded-3 border">

                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $employee->firstname }}"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $employee->lastname }}"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $employee->email }}"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $employee->age }}"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="text"
                        class="form-control"
                        value="{{ $employee->position->name }}"
                        readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">CV</label>

                    <div>
                        @if ($employee->cv)
                            <a href="{{ route('employees.downloadCv', $employee->id) }}"
                                class="btn btn-primary">

                                <i class="bi bi-download me-1"></i>
                                Download CV

                            </a>
                        @else
                            <p class="text-muted">
                                No CV uploaded.
                            </p>
                        @endif
                    </div>
                </div>

                <hr>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">

                    <a href="{{ route('employees.index') }}"
                        class="btn btn-outline-dark">
                        Back
                    </a>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection
