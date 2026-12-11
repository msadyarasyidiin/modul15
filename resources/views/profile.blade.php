@extends('layouts.app')

@section('content')
    <div class="container-sm mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>

        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="p-5 bg-light rounded-3 border">

                    <div class="text-center mb-4">
                        <i class="bi-person-circle fs-1"></i>
                        <h4>My Profile</h4>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text"
                            class="form-control"
                            value="{{ $user->name }}"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text"
                            class="form-control"
                            value="{{ $user->email }}"
                            readonly>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
