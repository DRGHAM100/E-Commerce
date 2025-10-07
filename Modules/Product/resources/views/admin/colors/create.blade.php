@extends('admin.layout.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Add New Color</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <div class="col-md-12">
                    <div class="card card-primary card-outline mb-4">
                        <form action="{{ route('colors.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Color Name</label>
                                    <input type="text" name="name" class="form-control" id="name" required />
                                </div>
                                <div class="mb-3">
                                    <label for="code" class="form-label">Color Code</label>
                                    <input type="color" name="code" class="form-control" id="code" required />
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" name="active" class="form-check-input" id="isActive" />
                                    <label class="form-check-label" for="isActive">Active</label>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
