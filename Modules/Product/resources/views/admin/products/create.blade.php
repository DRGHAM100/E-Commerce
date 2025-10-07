@extends('admin.layout.app')

@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Add New Product</h3>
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
                        <form action="{{ route("products.store") }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!--begin::Body-->
                            <div class="card-body row">
                            <div class="mb-3 col-md-6">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" id="title" required/>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="sku" class="form-label">SKU</label>
                                <input type="text" name="sku" class="form-control" id="sku" required/>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="category_id" class="form-label">Category</label>
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="sub_category_id" class="form-label">Sub Category</label>
                                <select name="sub_category_id" id="sub_category_id" class="form-control">
                                    <option value="">-- Select Sub Category --</option>
                                    @foreach ($subCategories as $subCategory)
                                        <option value="{{ $subCategory->id }}">{{ $subCategory->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="brand_id" class="form-label">Brand</label>
                                <select name="brand_id" id="brand_id" class="form-control">
                                    <option value="">-- Select Brand --</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="old_price" class="form-label">Old Price</label>
                                <input type="number" name="old_price" step="0.01" class="form-control" id="old_price" required/>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" name="price" step="0.01" class="form-control" id="price" required/>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="short_description" class="form-label">Short Description</label>
                                <input type="text" name="short_description" class="form-control" id="short_description"/>
                            </div>

                            <div class="mb-3 col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" class="form-control" id="description" rows="3"></textarea>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="additional_information" class="form-label">Additional Information</label>
                                <textarea name="additional_information" class="form-control" id="additional_information" rows="3"></textarea>
                            </div>

                            <div class="mb-3 col-md-6">
                                <label for="shipping_and_returns" class="form-label">Shipping & Returns</label>
                                <textarea name="shipping_and_returns" class="form-control" id="shipping_and_returns" rows="3"></textarea>
                            </div>
                            <div class="col-md-12">
                                <label for="shipping_and_returns" class="form-label">Colors</label><br>
                                <div class="mb-3 p-2">
                                    @foreach($colors as $color)
                                        <label for="color_{{ $color->id }}" class="form-label">{{ $color->name }}</label>
                                        <input type="checkbox" value="{{ $color->id }}" name="color_id[]" class="form-check-input" id="color_{{ $color->id }}" />
                                        &nbsp;
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label for="shipping_and_returns" class="form-label">Size</label><br>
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
                                            <tr>
                                                <td><input type="text" name="size_name[]" class="form-control"></td>
                                                <td><input type="text" name="size_price[]" class="form-control"></td>
                                                <td>
                                                    <button type="button" class="btn btn-primary btn-sm addRow">Add</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label for="images" class="form-label">Product Images</label>
                                <input type="file" name="images[]" class="form-control" multiple id="imageInput">
                            </div>

                            <div class="col-md-12 mt-3">
                                <label class="form-label">Preview & Primary</label>
                                <table class="table" id="imageTable">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Preview</th>
                                            <th>Primary</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>


                            <div class="mb-3 col-md-6">
                                <label class="form-check-label" for="isActive">Active</label>
                                <input type="checkbox" name="active" class="form-check-input" id="isActive" />
                            </div>

                            </div>
                            <!--end::Body-->
                            <!--begin::Footer-->
                            <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                            <!--end::Footer-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Quick Example-->
                </div>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
@endsection
@push('script')
<script src="{{ url('public/assets/tinymce/js/tinymce/tinymce.min.js') }}" referrerpolicy="origin"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Categories & Sub Categories
        const allSubCategories = @json($subCategories);
        const categorySelect = document.getElementById('category_id');
        const subCategorySelect = document.getElementById('sub_category_id');

        categorySelect.addEventListener('change', function () {
            const selectedCategoryId = parseInt(this.value);
            subCategorySelect.innerHTML = '<option value="">-- Select Sub Category --</option>';
            allSubCategories.filter(sub => sub.category_id === selectedCategoryId)
                .forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub.id;
                    option.textContent = sub.name;
                    subCategorySelect.appendChild(option);
                });
        });

        // Size Table
        const table = document.getElementById('sizeTable').getElementsByTagName('tbody')[0];
        table.addEventListener('click', function (e) {
            if (e.target.classList.contains('addRow')) {
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td><input type="text" name="size_name[]" class="form-control"></td>
                    <td><input type="text" name="size_price[]" class="form-control"></td>
                    <td><button type="button" class="btn btn-danger btn-sm removeRow">Delete</button></td>
                `;
                table.appendChild(newRow);
            }
            if (e.target.classList.contains('removeRow')) {
                const row = e.target.closest('tr');
                if (table.rows.length > 1) row.remove();
            }
        });

        // TinyMCE
        tinymce.init({
            selector: 'textarea',
            height: 250,
            menubar: false,
            plugins: [
                'advlist autolink lists link charmap preview anchor',
                'searchreplace visualblocks code fullscreen',
                'insertdatetime media table paste code help wordcount'
            ],
            toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
        });

        // Products Images
        const tableBody = document.querySelector('#imageTable tbody');

        document.getElementById('imageInput').addEventListener('change', function(e){
            const files = e.target.files;
            tableBody.innerHTML = '';

            for(let i = 0; i < files.length; i++){
                const file = files[i];
                const reader = new FileReader();

                reader.onload = function(event){
                    const row = document.createElement('tr');
                    row.dataset.fileName = file.name;

                    row.innerHTML = `
                        <td class="drag-handle">☰</td>
                        <td><img src="${event.target.result}" width="100"></td>
                        <td>
                            <input type="radio" class="form-check-input primary-radio" name="primary_image" value="${file.name}" ${i===0 ? 'checked' : ''}>
                        </td>
                        <input type="hidden" name="image_order[]" class="order-input" value="${file.name}">
                    `;
                    tableBody.appendChild(row);

                    if(i === 0) tableBody.prepend(row);
                }

                reader.readAsDataURL(file);
            }
        });

        // تفعيل السحب والإفلات
        new Sortable(tableBody, {
            animation: 150,
            handle: '.drag-handle',
            onEnd: function () {
                movePrimaryFirst();
                updateOrderInputs();
            }
        });

        // عند اختيار Primary
        document.addEventListener('change', function(e){
            if(e.target.classList.contains('primary-radio')){
                movePrimaryFirst();
                updateOrderInputs();
            }
        });

        // نقل الـ Primary أول صف
        function movePrimaryFirst(){
            const primaryRow = tableBody.querySelector('input.primary-radio:checked')?.closest('tr');
            if(primaryRow){
                tableBody.prepend(primaryRow);
            }
        }

        // تحديث قيم image_order[] قبل الإرسال
        function updateOrderInputs(){
            const rows = tableBody.querySelectorAll('tr');
            rows.forEach((row, index) => {
                const orderInput = row.querySelector('input.order-input');
                if(orderInput){
                    orderInput.value = row.dataset.fileName; // الاسم الأصلي
                }
            });
        }
    });

</script>
