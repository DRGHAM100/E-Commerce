<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of sub-categories or return AJAX data for DataTables.
     *
     * This method handles both standard page rendering and AJAX requests for DataTables.
     *
     * Steps:
     * 1. Check if the request is an AJAX request:
     *      - Retrieve all SubCategory records.
     *      - Format data using DataTables:
     *          - Add index column.
     *          - Add 'category' column by accessing the related category's name.
     *          - Add 'status' column displaying an icon for active/inactive state.
     *          - Add 'action' column with Edit and Delete buttons.
     *          - Mark 'status' and 'action' columns as raw HTML.
     *      - Return the formatted JSON response for DataTables.
     * 2. If not an AJAX request, render the standard sub-categories index view with the page title.
     * 3. On failure (exception), return JSON error with HTTP status 500.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = SubCategory::get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('category', function ($row) {
                        return $row->category->name;
                    })
                    ->addColumn('status', function ($row) {
                        return $row->active
                            ? '<i class="bi bi-check-circle-fill text-success" title="Active"></i>'
                            : '<i class="bi bi-x-circle-fill text-danger" title="Inactive"></i>';
                    })
                    ->addColumn('action', function ($row) {
                        $editUrl = route('sub-categories.edit', $row->id);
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

        return view('product::admin.sub-categories.index', [
            'title' => 'Sub Categories List',
        ]);
    }

    /**
     * Show the form for creating a new sub-category.
     */
    public function create()
    {
        return view('product::admin.sub-categories.create', [
            'title' => 'Add New Sub Category',
            'categories' => Category::active()->get()
        ]);
    }

    /**
     * Store a newly created sub-category in storage.
     *
     * This method handles the creation of a new SubCategory record.
     *
     * Steps:
     * 1. Validate the incoming request:
     *      - 'category_id': required and must exist in categories table.
     *      - 'name': required string, max 255 characters.
     *      - 'slug': required, unique string in sub_categories table, max 255 characters.
     *      - 'meta_title': required string, max 255 characters.
     *      - 'meta_description': optional.
     *      - 'meta_keywords': optional.
     *      - 'active': optional boolean.
     * 2. Attempt to create a new SubCategory record with the validated data:
     *      - Set 'active' based on the presence of the checkbox.
     *      - Record the currently authenticated user as 'created_by'.
     * 3. On success, redirect to the sub-categories index with a success message.
     * 4. On failure (exception), redirect back with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'     => 'required|string|max:255',
            'slug'  => 'required|string|max:255|unique:sub_categories,slug',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable',
            'active'   => 'nullable',
        ]);

        try {
            SubCategory::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'meta_title'  => $validated['meta_title'],
                'meta_description' => $validated['meta_description'],
                'meta_keywords' => $validated['meta_keywords'],
                'active' => $request->has('active'),
                'created_by' => Auth::user()->id
            ]);

            return redirect()->route('sub-categories.index')->with('success', 'Sub category created successfully.');
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create category. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified sub-category.
     */
    public function edit($id)
    {
        try {
            $sub_category = SubCategory::findOrFail($id);

            return view('product::admin.sub-categories.edit', [
                'title' => 'Edit Sub Cateogry',
                'categories' => Category::active()->get(),
                'sub_category'  => $sub_category,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('sub-categories.index')->withErrors(['error' => 'Sub Category not found.']);
        }
    }

    /**
     * Update the specified sub-category in storage.
     *
     * This method handles updating an existing SubCategory record.
     *
     * Steps:
     * 1. Retrieve the SubCategory by its ID or fail with a 404.
     * 2. Validate the incoming request:
     *      - 'category_id': required and must exist in categories table.
     *      - 'name': required string, max 255 characters.
     *      - 'slug': required, unique string in sub_categories table, max 255 characters (excluding current record).
     *      - 'meta_title': required string, max 255 characters.
     *      - 'meta_description': optional.
     *      - 'meta_keywords': optional.
     * 3. Attempt to update the SubCategory record with validated data:
     *      - Update 'active' based on the presence of the checkbox.
     * 4. Save the changes to the database.
     * 5. On success, redirect to the sub-categories index with a success message.
     * 6. On failure (exception), redirect back with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $sub_category = SubCategory::findOrFail($id);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'     => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sub_categories')->ignore($sub_category->id),
            ],
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable',
        ]);

        try {
            $sub_category->category_id = $validated['category_id'];

            $sub_category->name = $validated['name'];

            $sub_category->slug = $validated['slug'];

            $sub_category->meta_title = $validated['meta_title'];

            $sub_category->meta_description = $validated['meta_description'];

            $sub_category->meta_keywords = $validated['meta_keywords'];

            $sub_category->active = $request->has('active') ? 1 : 0;

            $sub_category->save();

            return redirect()->route('sub-categories.index')->with('success', 'Sub category updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update sub category.']);
        }
    }

    /**
     * Soft delete the specified sub-category.
     *
     * This method handles the soft deletion of a SubCategory record.
     *
     * Steps:
     * 1. Retrieve the SubCategory by its ID or fail with a 404.
     * 2. Attempt to delete the record using soft delete (does not permanently remove from database).
     * 3. On success, return a JSON response indicating success with a message.
     * 4. On failure (exception), return a JSON response with an error message and HTTP status 500.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $category = SubCategory::findOrFail($id);
            $category->delete();

            return response()->json(['success' => true, 'message' => 'Sub category deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete sub category.'], 500);
        }
    }
}
