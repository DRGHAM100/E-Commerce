@extends('admin.layout.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Product</h3>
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
                        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="card-body row">
                                <div class="mb-3 col-md-6">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" id="title" value="{{ old('title', $product->title) }}" required/>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" name="slug" class="form-control" id="slug" value="{{ old('slug', $product->slug) }}" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="sku" class="form-label">SKU</label>
                                    <input type="text" name="sku" class="form-control" id="sku" value="{{ old('sku', $product->sku) }}" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label for="category_id" class="form-label">Category</label>
                                    <select name="category_id" id="category_id" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label for="sub_category_id" class="form-label">Sub Category</label>
                                    <select name="sub_category_id" id="sub_category_id" class="form-control">
                                        <option value="">-- Select Sub Category --</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label for="brand_id" class="form-label">Brand</label>
                                    <select name="brand_id" id="brand_id" class="form-control">
                                        <option value="">-- Select Brand --</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 col-md-4">
                                    <label for="old_price" class="form-label">Old Price</label>
                                    <input type="number" name="old_price" step="0.01" class="form-control" id="old_price" value="{{ old('old_price', $product->old_price) }}" required/>
                                </div>

                                <div class="mb-3 col-md-4">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="number" name="price" step="0.01" class="form-control" id="price" value="{{ old('price', $product->price) }}" required/>
                                </div>

                                <div class="mb-3 col-md-4">
                                    <label for="short_description" class="form-label">Short Description</label>
                                    <input type="text" name="short_description" class="form-control" id="short_description" value="{{ old('short_description', $product->short_description) }}"/>
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control" id="description" rows="4">{{ old('description', $product->description) }}</textarea>
                                </div>

                                <div class="mb-3 col-md-6">
                                    <label for="additional_information" class="form-label">Additional Information</label>
                                    <textarea name="additional_information" class="form-control" id="additional_information" rows="4">{{ old('additional_information', $product->additional_information) }}</textarea>
                                </div>

                                <div class="mb-3 col-md-12">
                                    <label for="shipping_and_returns" class="form-label">Shipping & Returns</label>
                                    <textarea name="shipping_and_returns" class="form-control" id="shipping_and_returns" rows="4">{{ old('shipping_and_returns', $product->shipping_and_returns) }}</textarea>
                                </div>
                                <div class="col-md-12">
                                    <label for="shipping_and_returns" class="form-label">Colors</label><br>
                                    <div class="mb-3 p-2">
                                           @foreach($colors as $color)
                                                <label for="color_{{ $color->id }}">{{ $color->name }}</label>
                                                <input type="checkbox"
                                                    class="form-check-input"
                                                    value="{{ $color->id }}"
                                                    name="color_id[]"
                                                    id="color_{{ $color->id }}"
                                                    {{ $product->colors->contains($color->id) ? 'checked' : '' }} />
                                                &nbsp;
                                            @endforeach
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label for="sizes" class="form-label">Sizes</label><br>
                                    <div class="mb-3 p-2">
                                        <table class="table" id="sizeTable">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Price</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($product->sizes as $size)
                                                    <tr>
                                                        <td>
                                                            <input type="hidden" name="size_id[]" value="{{ $size->id }}">
                                                            <input type="text" name="size_name[]" class="form-control" value="{{ $size->name }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="size_price[]" class="form-control" value="{{ $size->price }}">
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-sm removeRow">Delete</button>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td>
                                                            <input type="text" name="size_name[]" class="form-control">
                                                        </td>
                                                        <td>
                                                            <input type="text" name="size_price[]" class="form-control">
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-primary btn-sm addRow">Add</button>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            <button type="button" class="btn btn-primary btn-sm float-end" id="addRow">Add Size</button>
                                        </table>

                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label for="images" class="form-label">Product Images</label>
                                    <input type="file" name="images_new[]" class="form-control" multiple id="imageInput">
                                </div>

                                <div class="col-md-12 mt-3">
                                    <label class="form-label">Existing Images</label>
                                    <table class="table" id="imageTable">
                                        <thead>
                                            <tr>
                                                <th>Preview</th>
                                                <th>Primary</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($product->images as $image)
                                                <tr data-id="{{ $image->id }}">
                                                    <td><img src="{{ route('product.image', $image->filename) }}" width="100"></td>
                                                    <td>
                                                        <input type="radio" class="form-check-input" name="primary_image" value="{{ $image->id }}" {{ $image->is_primary ? 'checked' : '' }}>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-danger btn-sm removeImageOld" data-id="{{ $image->id }}">Delete</button>
                                                    </td>

                                                    <!-- hidden input لإرسال الصورة إذا لم يتم حذفها -->
                                                    <input type="hidden" name="existing_image_ids[]" value="{{ $image->id }}">
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" name="active" class="form-check-input" id="isActive" {{ $product->active ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive">Active</label>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update Product</button>
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    const allSubCategories = @json($subCategories);
    const selectedCategoryId = {{ $product->category_id ?? 'null' }};
    const selectedSubCategoryId = {{ $product->sub_category_id ?? 'null' }};

    document.addEventListener('DOMContentLoaded', function () {
        const categorySelect = document.getElementById('category_id');
        const subCategorySelect = document.getElementById('sub_category_id');

        function populateSubCategories(categoryId, selectedSubId = null) {
            subCategorySelect.innerHTML = '<option value="">-- Select Sub Category --</option>';

            const filteredSubs = allSubCategories.filter(sub => sub.category_id === categoryId);

            filteredSubs.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.textContent = sub.name;
                if (selectedSubId && sub.id === selectedSubId) {
                    option.selected = true;
                }
                subCategorySelect.appendChild(option);
            });
        }

        if (selectedCategoryId) {
            populateSubCategories(selectedCategoryId, selectedSubCategoryId);
        }

        categorySelect.addEventListener('change', function () {
            const categoryId = parseInt(this.value);
            populateSubCategories(categoryId);
        });

        // Size Table
        const table = document.getElementById('sizeTable').getElementsByTagName('tbody')[0];
        table.addEventListener('click', function (e) {
            if (e.target.classList.contains('removeRow')) {
                const row = e.target.closest('tr');
                if (table.rows.length > 1) row.remove();
            }
        });
        document.getElementById('addRow').addEventListener('click', function() {
            let tableBody = document.querySelector('#sizeTable tbody');
            let newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td><input type="text" name="size_name[]" class="form-control"></td>
                <td><input type="text" name="size_price[]" class="form-control"></td>
                <td><button type="button" class="btn btn-danger btn-sm removeRow">Delete</button></td>
            `;
            tableBody.appendChild(newRow);
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('removeRow')) {
                e.target.closest('tr').remove();
            }
        });


        // Product Images
        document.getElementById('imageInput').addEventListener('change', function(e){
            const files = e.target.files;
            const tableBody = document.querySelector('#imageTable tbody');

            for(let i=0; i<files.length; i++){
                const reader = new FileReader();
                reader.onload = function(event){
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td><img src="${event.target.result}" width="100"></td>
                        <td><input type="radio" class="form-check-input" name="primary_image_new" value="${files[i].name}"></td>
                        <td><button type="button" class="btn btn-danger btn-sm removeImageNew">Delete</button></td>
                    `;
                    tableBody.appendChild(row);
                }
                reader.readAsDataURL(files[i]);
            }
        });

        document.addEventListener('click', function(e){
            if(e.target.classList.contains('removeImageOld')){
                e.target.closest('tr').remove();
            }
            if(e.target.classList.contains('removeImageNew')){
                e.target.closest('tr').remove();
            }
        });
    });
</script>
@endpush
