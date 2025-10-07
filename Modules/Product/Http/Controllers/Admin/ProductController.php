<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    /**
     * Display a listing of products or return AJAX data for DataTables.
     *
     * This method supports both standard page requests and AJAX requests:
     * 1. For AJAX requests:
     *    - Retrieve all products from the database.
     *    - Format the data for DataTables, including:
     *       • Index column
     *       • Status column with icons for active/inactive
     *       • Action buttons (Edit & Delete)
     *    - Return the data as a JSON response for DataTables consumption.
     * 2. For normal requests:
     *    - Render the products list view.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Product::get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('status', function ($row) {
                        return $row->active
                            ? '<i class="bi bi-check-circle-fill text-success" title="Active"></i>'
                            : '<i class="bi bi-x-circle-fill text-danger" title="Inactive"></i>';
                    })
                    ->addColumn('action', function ($row) {
                        $editUrl = route('products.edit', $row->id);
                        return '
                            <a href="'.$editUrl.'" class="btn btn-primary btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm delete-btn" data-id="'.$row->id.'">Delete</button>
                        ';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);

            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to load data.'], 500);
            }
        }

        return view('product::admin.products.index', [
            'title' => 'Products List',
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('product::admin.products.create', [
            'title' => 'Add New Product',
            'categories' => \App\Models\Category::active()->get(),
            'subCategories' => \App\Models\SubCategory::active()->get(),
            'brands' => \App\Models\Brand::active()->get(),
            'colors' => \App\Models\Color::active()->get()
        ]);
    }

    /**
     * Store a newly created product in storage.
     *
     * This method performs the following operations:
     * 1. Validate the incoming request data, including:
     *    - Basic product fields (title, SKU, prices, descriptions)
     *    - Category, sub-category, and brand associations
     *    - Uploaded images
     * 2. Generate a unique slug for the product.
     * 3. Create the main product record.
     * 4. Associate selected colors with the product (many-to-many).
     * 5. Create product sizes with their respective prices and sort order.
     * 6. Handle image uploads:
     *    - Store files in 'public/products'
     *    - Maintain the specified display order
     *    - Set the primary image based on input or default to first image
     * 7. Return a redirect response to the products list with a success message.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'sku' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'old_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'additional_information' => 'nullable|string',
            'shipping_and_returns' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $slug = \Str::slug($validated['title'], '-');

        $count = Product::checkSlug($slug);

        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $validated['slug'] = $slug;

        try {
            $product = Product::create([
                'title' => $validated['title'],
                'slug' => $validated['slug'],
                'sku' => $validated['sku'],
                'category_id' => $validated['category_id'] ?? null,
                'sub_category_id' => $validated['sub_category_id'] ?? null,
                'brand_id' => !empty($validated['brand_id']) ? $validated['brand_id'] : null,
                'old_price' => $validated['old_price'],
                'price' => $validated['price'],
                'short_description' => $validated['short_description'] ?? null,
                'description' => $validated['description'] ?? null,
                'additional_information' => $validated['additional_information'] ?? null,
                'shipping_and_returns' => $validated['shipping_and_returns'] ?? null,
                'active' => $request->has('active') ? 1 : 0,
                'created_by' => Auth::id(),
            ]);

            if ($request->has('color_id')) {
                $product->colors()->sync($request->color_id);
            }

            $names  = $request->input('size_name', []);
            $prices = $request->input('size_price', []);

            foreach ($names as $i => $name) {
                $name = trim((string) $name);
                if ($name === '') continue;

                ProductSize::create([
                    'product_id' => $product->id,
                    'name'       => $name,
                    'price'      => (float) ($prices[$i] ?? 0),
                    'sort_order' => $i,
                ]);
            }

            $uploadedFiles = [];
            $orderInputs = $request->input('image_order', []);
            $primaryName = $request->input('primary_image');

            $files = $request->file('images');

            if($files && count($files)){
                $mappedFiles = [];
                foreach($files as $file){
                    $mappedFiles[$file->getClientOriginalName()] = $file;
                }

                foreach($orderInputs as $index => $originalName){
                    if(isset($mappedFiles[$originalName])){
                        $file = $mappedFiles[$originalName];
                        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                        $file->storeAs('public/products', $filename);

                        $product->images()->create([
                            'filename' => $filename,
                            'is_primary' => false,
                            'order' => $index,
                        ]);

                        $uploadedFiles[$originalName] = $filename;
                    }
                }
            }

            if($primaryName && isset($uploadedFiles[$primaryName])){
                $product->images()->update(['is_primary' => false]);
                $image = $product->images()->where('filename', $uploadedFiles[$primaryName])->first();
                if($image){
                    $image->update(['is_primary' => true]);
                }
            } else {
                $firstImage = $product->images()->orderBy('order')->first();
                if($firstImage){
                    $firstImage->update(['is_primary' => true]);
                }
            }

            return redirect()->route('products.index')->with('success', 'Product created successfully.');
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create product. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit($id)
    {
        try {
            $product = Product::with('sizes')->findOrFail($id);

            return view('product::admin.products.edit', [
                'title' => 'Edit Product',
                'product'  => $product,
                'categories' => \App\Models\Category::active()->get(),
                'subCategories' => \App\Models\SubCategory::active()->get(),
                'brands' => \App\Models\Brand::active()->get(),
                'colors' => \App\Models\Color::active()->get()
            ]);
        } catch (\Exception $e) {
            return redirect()->route('products.index')->withErrors(['error' => 'Product not found.']);
        }
    }

    /**
     * Update the specified product in storage.
     *
     * This method handles updating an existing product, including:
     * 1. Validating the incoming request data:
     *    - Product basic fields (title, SKU, slug, prices, descriptions)
     *    - Category, sub-category, and brand associations
     *    - Optional color selections
     *    - Sizes with their IDs, names, and prices
     *    - Existing and new images, including primary image selection
     *
     * 2. Updating the main product record with validated data.
     *
     * 3. Syncing selected colors (many-to-many relationship).
     *
     * 4. Updating product sizes:
     *    - Existing sizes are updated if their ID is provided
     *    - New sizes are created if no ID exists
     *    - Sizes not included in the request are deleted
     *
     * 5. Handling product images:
     *    - Remove deleted images from storage and database
     *    - Upload new images and save their order
     *    - Set the primary image based on request input or default
     *
     * 6. Redirects back to products list with a success message.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'sku' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products')->ignore($product->id),
            ],
            'brand_id' => 'nullable|exists:brands,id',
            'old_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'additional_information' => 'nullable|string',
            'shipping_and_returns' => 'nullable|string',
        ]);

        try {
            $product->title = $validated['title'];
            $product->slug =  $validated['slug'];
            $product->sku =  $validated['sku'];

            $product->category_id = $validated['category_id'] ?? null;
            $product->sub_category_id = $validated['sub_category_id'] ?? null;
            $product->brand_id = !empty($validated['brand_id']) ? $validated['brand_id'] : null;

            $product->old_price = $validated['old_price'];
            $product->price = $validated['price'];
            $product->short_description = $validated['short_description'] ?? null;
            $product->description = $validated['description'] ?? null;
            $product->additional_information = $validated['additional_information'] ?? null;
            $product->shipping_and_returns = $validated['shipping_and_returns'] ?? null;

            $product->active = $request->has('active') ? 1 : 0;

            $product->save();

            if ($request->has('color_id')) {
                $product->colors()->sync($request->color_id);
            } else {
                $product->colors()->sync([]);
            }

            $ids    = $request->input('size_id', []);
            $names  = $request->input('size_name', []);
            $prices = $request->input('size_price', []);

                $keptIds = [];

            foreach ($names as $i => $name) {
                $name  = trim((string) $name);
                $price = (float) ($prices[$i] ?? 0);
                $id    = $ids[$i] ?? null;

                if ($name === '') {
                    continue;
                }

                if ($id) {
                    $size = ProductSize::where('product_id', $product->id)
                        ->where('id', $id)->first();

                    if ($size) {
                        $size->update([
                            'name'       => $name,
                            'price'      => $price,
                            'sort_order' => $i,
                        ]);
                        $keptIds[] = $size->id;
                    }
                } else {
                    $size = ProductSize::create([
                        'product_id' => $product->id,
                        'name'       => $name,
                        'price'      => $price,
                        'sort_order' => $i,
                    ]);
                    $keptIds[] = $size->id;
                }
            }


            ProductSize::where('product_id', $product->id)
                ->whereNotIn('id', $keptIds)
                ->delete();

            $oldImageIds = $product->images->pluck('id')->toArray();
            $keptIds = $request->input('existing_image_ids', []);
            $deletedIds = array_diff($oldImageIds, $keptIds);

            foreach ($deletedIds as $id) {
                $image = $product->images()->find($id);
                if ($image) {
                    $filePath = storage_path('app/private/products/' . $image->filename);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                    $image->delete();
                }
            }

            if ($request->hasFile('images_new')) {
                foreach ($request->file('images_new') as $file) {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('public/products', $filename);

                    $product->images()->create([
                        'filename' => $filename,
                        'is_primary' => false,
                        'order' => count($keptIds)
                    ]);
                }
            }

            $primaryOld = $request->input('primary_image');
            $primaryNew = $request->input('primary_image_new');

            $product->images()->update(['is_primary' => false]);

            if ($primaryOld) {
                $product->images()->where('id', $primaryOld)->update(['is_primary' => true]);
            } elseif ($primaryNew) {
                $product->images()->where('filename', $primaryNew)->update(['is_primary' => true]);
            }

            return redirect()->route('products.index')->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update product: ' . $e->getMessage()]);
        }
    }

    /**
     * Soft delete the specified product.
     *
     * This method performs a soft deletion of a product.
     * Soft deleting means the product is not permanently removed from the database,
     * but is marked as deleted using the `deleted_at` timestamp.
     *
     * Steps:
     * 1. Find the product by its ID.
     * 2. Call the `delete()` method to perform a soft delete.
     * 3. Return a JSON response indicating success.
     * 4. If an exception occurs (e.g., product not found), return a JSON error with status 500.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();

            return response()->json(['success' => true, 'message' => 'Product deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete product.'], 500);
        }
    }

    /**
     * Display a product image stored in storage/private/public/products
     *
     * @param string $filename The image file name
     * @return \Illuminate\Http\Response
     */
    public function showImage($filename)
    {
        $path = storage_path('app/private/public/products/' . $filename);

        if (!file_exists($path)) {
            abort(404);
        }

        $file = file_get_contents($path);
        $type = mime_content_type($path);

        return response($file, 200)->header('Content-Type', $type);
    }

}
