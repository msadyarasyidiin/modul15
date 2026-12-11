@extends('layouts.app')

@section('content')
<div class="container-sm mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="p-5 bg-light rounded-3 border">

                <form action="{{ route('employees.update', $employee->id) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">First Name</label>

                        <input type="text"
                            name="firstName"
                            class="form-control @error('firstName') is-invalid @enderror"
                            value="{{ old('firstName', $employee->firstname) }}">

                        @error('firstName')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Name</label>

                        <input type="text"
                            name="lastName"
                            class="form-control @error('lastName') is-invalid @enderror"
                            value="{{ old('lastName', $employee->lastname) }}">

                        @error('lastName')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input type="text"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $employee->email) }}">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Age</label>

                        <input type="text"
                            name="age"
                            class="form-control @error('age') is-invalid @enderror"
                            value="{{ old('age', $employee->age) }}">

                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Position</label>

                        <select name="position"
                            class="form-select @error('position') is-invalid @enderror">

                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}"
                                    @selected(old('position', $employee->position_id) == $position->id)>
                                    {{ $position->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">CV</label>

                        @if ($employee->cv)
                            <div class="alert alert-info">
                                Current CV: {{ basename($employee->cv) }}
                            </div>
                        @else
                            <div class="alert alert-secondary">
                                No CV uploaded.
                            </div>
                        @endif

                        <input type="file"
                            name="cv"
                            accept=".pdf"
                            class="form-control @error('cv') is-invalid @enderror">

                        <div class="form-text">
                            PDF file, maximum size 2 MB.
                            Leave empty to keep the current CV.
                        </div>

                        @error('cv')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">

                        <a href="{{ route('employees.index') }}"
                            class="btn btn-outline-dark">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
