@extends('admin.layout.app')

@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Discount</h3>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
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
                    <!--begin::Quick Example-->
                    <div class="card card-primary card-outline mb-4">
                        <!--begin::Form-->
                        <form action="{{ route('discounts.update', $discount->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <!--begin::Body-->
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Discount Name</label>
                                    <input type="text" name="name" class="form-control" id="name"
                                           value="{{ old('name', $discount->name) }}" required/>
                                </div>
                                <div class="mb-3">
                                    <label for="type" class="form-label">Discount Type</label>
                                    <select name="type" id="type" class="form-control" required>
                                        <option value="">-- Select Type --</option>
                                        <option value="fixed" {{ old('type', $discount->type) == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                        <option value="percent" {{ old('type', $discount->type) == 'percent' ? 'selected' : '' }}>Percent</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Amount</label>
                                    <input type="number" name="amount" class="form-control" id="amount"
                                           value="{{ old('amount', $discount->amount) }}" min="0" step="0.01" required/>
                                </div>
                                <div class="mb-3">
                                    <label for="expired_at" class="form-label">Expiration Date</label>
                                    <input type="datetime-local" name="expired_at" class="form-control" id="expired_at"
                                           value="{{ old('expired_at', $discount->expired_at ? $discount->expired_at : '') }}"/>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" name="active" class="form-check-input" id="isActive"
                                           {{ old('active', $discount->active) ? 'checked' : '' }}/>
                                    <label class="form-check-label" for="isActive">Active</label>
                                </div>
                            </div>
                            <!--end::Body-->
                            <!--begin::Footer-->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('discounts.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                            <!--end::Footer-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Quick Example-->
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
@endsection
