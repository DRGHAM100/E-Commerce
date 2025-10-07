<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories or return AJAX data for DataTables.
     *
     * This method handles two scenarios:
     *  1. Standard page load: returns the categories index view with the page title.
     *  2. AJAX request: returns JSON data formatted for DataTables.
     *
     * AJAX DataTables processing:
     *  - Retrieves all categories from the database.
     *  - Adds an index column for row numbering.
     *  - Adds a 'status' column with icons indicating active/inactive state.
     *  - Adds an 'action' column with Edit and Delete buttons.
     *  - Marks 'status' and 'action' columns as raw HTML.
     *  - Handles exceptions and returns a JSON error response if the query fails.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Category::get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('status', function ($row) {
                        return $row->active
                            ? '<i class="bi bi-check-circle-fill text-success" title="Active"></i>'
                            : '<i class="bi bi-x-circle-fill text-danger" title="Inactive"></i>';
                    })
                    ->addColumn('action', function ($row) {
                        $editUrl = route('categories.edit', $row->id);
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

        return view('product::admin.categories.index', [
            'title' => 'Categories List',
        ]);
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('product::admin.categories.create', [
            'title' => 'Add New Category',
        ]);
    }

    /**
     * Store a newly created category in storage.
     *
     * This method handles the creation of a new category with optional image upload.
     *
     * Validation:
     *  - Ensures required fields: name, slug, meta_title.
     *  - Ensures slug is unique in the categories table.
     *  - Validates optional fields: meta_description, meta_keywords, btn_name, home_screen, active.
     *  - Validates optional image upload: jpg, jpeg, png, svg, gif, max size 2MB.
     *
     * Processing:
     *  - If an image file is uploaded, store it in the 'public/categories' directory.
     *  - Create the category with all validated fields and additional flags:
     *      - home_screen: boolean, true if checkbox is checked.
     *      - active: boolean, true if checkbox is checked.
     *      - created_by: ID of the currently authenticated user.
     *
     * Exception handling:
     *  - Returns back with an error message if the creation fails.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'slug'  => 'required|string|max:255|unique:categories,slug',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,svg,gif|max:2048',
            'btn_name' => 'nullable',
            'home_screen'   => 'nullable',
            'active'   => 'nullable',
        ]);

        try {

            $image = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image')->store('categories', 'public');
            }

            Category::create([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'meta_title'  => $validated['meta_title'],
                'meta_description' => $validated['meta_description'],
                'meta_keywords' => $validated['meta_keywords'],
                'image' => $image,
                'btn_name' => $validated['btn_name'],
                'home_screen' => $request->has('home_screen'),
                'active' => $request->has('active'),
                'created_by' => Auth::user()->id
            ]);

            return redirect()->route('categories.index')->with('success', 'Category created successfully.');
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create category. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit($id)
    {
        try {
            $category = Category::findOrFail($id);

            return view('product::admin.categories.edit', [
                'title' => 'Edit Cateogry',
                'category'  => $category,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('categories.index')->withErrors(['error' => 'Category not found.']);
        }
    }

    /**
     * Update the specified category in storage.
     *
     * This method handles updating an existing category, including optional image upload.
     *
     * Validation:
     *  - Ensures required fields: name, slug, meta_title.
     *  - Ensures slug is unique in the categories table, excluding the current category.
     *  - Validates optional fields: meta_description, meta_keywords, btn_name, home_screen.
     *  - Validates optional image upload: jpg, jpeg, png, svg, gif, max size 2MB.
     *
     * Processing:
     *  - Updates the category's fields with validated input.
     *  - Converts checkboxes to boolean flags:
     *      - home_screen: 1 if checked, 0 otherwise.
     *      - active: 1 if checked, 0 otherwise.
     *  - If an image is uploaded, stores it in the 'public/categories' directory and updates the image path.
     *
     * Exception handling:
     *  - Returns back with an error message if the update fails.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id The ID of the category to update
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id),
            ],
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,svg,gif|max:2048',
            'btn_name' => 'nullable',
            'home_screen'   => 'nullable',
        ]);

        try {
            $category->name = $validated['name'];

            $category->slug = $validated['slug'];

            $category->meta_title = $validated['meta_title'];

            $category->meta_description = $validated['meta_description'];

            $category->meta_keywords = $validated['meta_keywords'];

            $category->btn_name = $validated['btn_name'];

            $category->home_screen = $request->has('home_screen') ? 1 : 0;

            $category->active = $request->has('active') ? 1 : 0;

            if ($request->hasFile('image')) {
                $category->image = $request->file('image')->store('categories', 'public');
            }

            $category->save();

            return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update category.']);
        }
    }

    /**
     * Soft delete the specified category along with its subcategories.
     *
     * This method performs a soft delete, meaning the records are not permanently removed
     * from the database, allowing for potential restoration later.
     *
     * Processing:
     *  - Finds the category by its ID.
     *  - Deletes all associated subcategories using the `subCategories()` relationship.
     *  - Soft deletes the category itself.
     *
     * Response:
     *  - Returns a JSON response with success status and message on successful deletion.
     *  - Returns a JSON error with HTTP 500 if the deletion fails.
     *
     * @param int $id The ID of the category to delete
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->subCategories()->delete();
            $category->delete();

            return response()->json(['success' => true, 'message' => 'Category deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete category.'], 500);
        }
    }
}
