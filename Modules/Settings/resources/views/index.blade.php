@extends('admin.layout.app')

@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">System Settings</h3>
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
                        <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">

                                <div class="mb-3">
                                    <label for="website_name" class="form-label">Website Name</label>
                                    <input type="text" name="website_name" class="form-control" id="website_name" value="{{ Settings::get('website_name') ?? 'Drgham' }}"/>
                                </div>

                                <div class="mb-3">
                                    <label for="logo" class="form-label">Logo</label>
                                    <input type="file" name="logo" class="form-control" id="logo"/>
                                    @if(Settings::get('logo'))
                                        <img src="{{ asset('public/storage/' . Settings::get('logo')) }}" alt="Logo" class="mt-2" style="height:50px;">
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="favicon" class="form-label">Favicon</label>
                                    <input type="file" name="favicon" class="form-control" id="favicon"/>
                                    @if(Settings::get('favicon'))
                                        <img src="{{ asset('public/storage/' . Settings::get('favicon')) }}" alt="Favicon" class="mt-2" style="height:30px;">
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="footer_logo" class="form-label">Footer Logo</label>
                                    <input type="file" name="footer_logo" class="form-control" id="footer_logo"/>
                                    @if(Settings::get('footer_logo'))
                                        <img src="{{ asset('public/storage/' . Settings::get('footer_logo')) }}" alt="Logo" class="mt-2" style="height:50px;">
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="footer_description" class="form-label">Footer Description</label>
                                    <textarea name="footer_description" class="form-control" id="footer_description">{{ Settings::get('footer_description') ?? "Drgham Dakhol E-commerce offers premium products with fast delivery across the UAE. Contact us for any inquiries or support." }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="facebook_link" class="form-label">Facebook Link</label>
                                    <input type="url" name="facebook_link" class="form-control" id="facebook_link" value="{{ Settings::get('facebook_link') ?: 'https://www.facebook.com/drgham.dakhol.2025' }}"/>
                                </div>

                                <div class="mb-3">
                                    <label for="x_link" class="form-label">X (Twitter) Link</label>
                                    <input type="url" name="x_link" class="form-control" id="x_link" value="{{ Settings::get('x_link') }}"/>
                                </div>

                                <div class="mb-3">
                                    <label for="youtube_link" class="form-label">Youtube Link</label>
                                    <input type="url" name="youtube_link" class="form-control" id="youtube_link" value="{{ Settings::get('youtube_link') }}"/>
                                </div>

                                <div class="mb-3">
                                    <label for="pinterest_link" class="form-label">Pinterest Link</label>
                                    <input type="url" name="pinterest_link" class="form-control" id="pinterest_link" value="{{ Settings::get('pinterest_link') }}"/>
                                </div>

                                <div class="mb-3">
                                    <label for="instagram_link" class="form-label">Instagram Link</label>
                                    <input type="url" name="instagram_link" class="form-control" id="instagram_link" value="{{ Settings::get('instagram_link') ?: 'https://www.instagram.com/drghamdakhol' }}"/>
                                </div>

                                <div class="mb-3">
                                    <label for="mobile" class="form-label">Mobile</label>
                                    <input type="text" name="mobile" class="form-control" id="mobile" value="{{ Settings::get('mobile') ?? "+971569184468" }}"/>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Save Settings</button>
                            </div>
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
