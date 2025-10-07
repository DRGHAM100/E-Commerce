<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class BrandController extends Controller
{
    /**
     * Display a listing of brands or return AJAX data for DataTables.
     *
     * This method handles both standard HTTP requests and AJAX requests for
     * dynamic DataTables rendering. When an AJAX request is detected, it fetches
     * all brands and formats them for DataTables, including:
     *   - Index column
     *   - Status indicator (active/inactive) with icons
     *   - Action buttons (Edit & Delete)
     *
     * In case of errors during AJAX processing, it returns a JSON error response.
     *
     * For normal HTTP requests, it renders the brands list view.
     *
     * @param \Illuminate\Http\Request $request The incoming request instance
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Brand::get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('status', function ($row) {
                        // Display active status with icon
                        return $row->active
                            ? '<i class="bi bi-check-circle-fill text-success" title="Active"></i>'
                            : '<i class="bi bi-x-circle-fill text-danger" title="Inactive"></i>';
                    })
                    ->addColumn('action', function ($row) {
                        // Generate edit and delete buttons
                        $editUrl = route('brands.edit', $row->id);
                        return '
                            <a href="'.$editUrl.'" class="btn btn-primary btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm delete-btn" data-id="'.$row->id.'">Delete</button>
                        ';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);

            } catch (\Exception $e) {
                // Return JSON error on failure
                return response()->json(['error' => 'Failed to load data.'], 500);
            }
        }

        // Render the brands list view
        return view('product::admin.brands.index', [
            'title' => 'Brands List',
        ]);
    }

    /**
     * Show the form for creating a new brand.
     */
    public function create()
    {
        return view('product::admin.brands.create', [
            'title' => 'Add New Brand',
        ]);
    }

    /**
     * Store a newly created brand in storage.
     *
     * This method handles the creation of a new brand record in the database.
     * Steps performed:
     *  1. Validate incoming request data to ensure required fields are present and properly formatted.
     *  2. Generate a URL-friendly slug from the brand name. If the slug already exists,
     *     append a number to ensure uniqueness.
     *  3. Merge the slug into the validated data.
     *  4. Create the brand record with additional fields:
     *       - active status based on checkbox input
     *       - created_by set to the current authenticated user
     *  5. Return a redirect with a success message on success.
     *  6. Catch any exceptions and return back with an error message if creation fails.
     *
     * @param \Illuminate\Http\Request $request The incoming HTTP request containing brand data
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable',
            'description' => 'nullable|string',
            'active' => 'nullable',
        ]);

        $slug = \Str::slug($validated['name'], '-');

        $count = Brand::checkSlug($slug);

        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $validated['slug'] = $slug;

        try {
            // Create new brand record
            Brand::create([
                'name' => $validated['name'],
                'slug' => $slug,
                'meta_title'  => $validated['meta_title'],
                'meta_description' => $validated['meta_description'],
                'meta_keywords' => $validated['meta_keywords'],
                'description' => $validated['description'] ?? null,
                'active' => $request->has('active'),
                'created_by' => Auth::user()->id,
            ]);

            return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
        } catch (\Exception $e) {
            // Return back with error message if creation fails
            return back()->with(['error' => 'Failed to create brand. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified brand.
     */
    public function edit($id)
    {
        try {
            // Find brand or fail
            $brand = Brand::findOrFail($id);

            return view('product::admin.brands.edit', [
                'title' => 'Edit Brand',
                'brand' => $brand,
            ]);
        } catch (\Exception $e) {
            // Redirect back if brand not found
            return redirect()->route('brands.index')->withErrors(['error' => 'Brand not found.']);
        }
    }

    /**
     * Update the specified brand in storage.
     *
     * This method handles updating an existing brand record.
     * Steps performed:
     *  1. Retrieve the brand by its ID. Throws a 404 if not found.
     *  2. Validate incoming request data, ensuring:
     *       - name and slug are required and properly formatted
     *       - slug is unique among brands except for the current brand
     *       - meta_title is required; meta_description, meta_keywords, description are optional
     *  3. Update the brand's attributes:
     *       - name, slug, description, meta_title, meta_description, meta_keywords
     *       - active status based on checkbox input
     *  4. Save the changes to the database.
     *  5. Return a redirect with a success message on success.
     *  6. Catch any exceptions and return back with an error message if update fails.
     *
     * @param \Illuminate\Http\Request $request The incoming HTTP request containing brand data
     * @param int $id The ID of the brand to update
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Find the brand by id
        $brand = Brand::findOrFail($id);

        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands')->ignore($brand->id),
            ],
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable',
            'description' => 'nullable|string',
        ]);

        try {
            // Update brand fields
            $brand->name = $validated['name'];

            $brand->slug = $validated['slug'];

            $brand->description = $validated['description'] ?? null;

            $brand->meta_title = $validated['meta_title'];

            $brand->meta_description = $validated['meta_description'];

            $brand->meta_keywords = $validated['meta_keywords'];

            $brand->active = $request->has('active') ? 1 : 0;

            // Save changes
            $brand->save();

            return redirect()->route('brands.index')->with('success', 'Brand updated successfully.');
        } catch (\Exception $e) {
            // Return back with error message on failure
            return back()->withErrors(['error' => 'Failed to update brand.']);
        }
    }

    /**
     * Soft delete the specified brand.
     *
     * This method handles the soft deletion of a brand record.
     * Steps performed:
     *  1. Retrieve the brand by its ID. Throws a 404 if not found.
     *  2. Perform a soft delete using Eloquent's delete() method,
     *     which sets the deleted_at timestamp without removing the record permanently.
     *  3. Return a JSON response indicating success.
     *  4. Catch any exceptions and return a JSON error response with status 500 if deletion fails.
     *
     * @param int $id The ID of the brand to delete
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            // Find the brand and delete
            $brand = Brand::findOrFail($id);
            $brand->delete();

            return response()->json(['success' => true, 'message' => 'Brand deleted successfully.']);
        } catch (\Exception $e) {
            // Return JSON error if deletion fails
            return response()->json(['error' => 'Failed to delete brand.'], 500);
        }
    }
}
