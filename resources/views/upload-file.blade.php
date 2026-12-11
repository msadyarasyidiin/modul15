@extends('layouts.app')

@section('content')
    <div class="container-sm mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="p-5 bg-light rounded-3 border">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('upload.file') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Select File
                            </label>

                            <input type="file"
                                name="file"
                                class="form-control"
                                accept=".txt"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Storage Disk
                            </label>

                            <select name="disk" class="form-select">
                                <option value="local">Local</option>
                                <option value="public">Public</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="btn btn-primary">
                            Upload File
                        </button>

                    </form>

                    <hr>

                    <form action="{{ route('delete.file') }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Storage Disk
                            </label>

                            <select name="disk" class="form-select">
                                <option value="local">Local</option>
                                <option value="public">Public</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="btn btn-danger">
                            Delete File
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
