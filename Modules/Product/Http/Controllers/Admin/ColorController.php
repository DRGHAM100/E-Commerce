<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class ColorController extends Controller
{
    /**
     * Display a listing of colors or return AJAX data for DataTables.
     *
     * This method handles both normal page requests and AJAX requests for DataTables:
     *
     * AJAX Request:
     *  - Retrieves all Color records from the database.
     *  - Prepares data for DataTables with:
     *      - Index column
     *      - Status column (active/inactive with icons)
     *      - Color preview column showing a small colored square
     *      - Action column with Edit and Delete buttons
     *  - Returns the data in JSON format for DataTables consumption.
     *
     * Standard Request:
     *  - Returns the colors index view with a page title.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Color::get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('status', function ($row) {
                        return $row->active
                            ? '<i class="bi bi-check-circle-fill text-success" title="Active"></i>'
                            : '<i class="bi bi-x-circle-fill text-danger" title="Inactive"></i>';
                    })
                    ->addColumn('code_color', function ($row) {
                        return '
                            <span style="display:inline-block;width:20px;height:20px;border:1px solid #ccc;background-color: ' . $row->code . ';"></span>
                        ';
                    })
                    ->addColumn('action', function ($row) {
                        $editUrl = route('colors.edit', $row->id);
                        return '
                            <a href="'.$editUrl.'" class="btn btn-primary btn-sm">Edit</a>
                            <button type="button" class="btn btn-danger btn-sm delete-btn" data-id="'.$row->id.'">Delete</button>
                        ';
                    })
                    ->rawColumns(['status', 'code_color', 'action'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to load data.'], 500);
            }
        }

        return view('product::admin.colors.index', [
            'title' => 'Colors List',
        ]);
    }

    /**
     * Show the form for creating a new color.
     */
    public function create()
    {
        return view('product::admin.colors.create', [
            'title' => 'Add New Color',
        ]);
    }

    /**
     * Store a newly created color in storage.
     *
     * This method handles the creation of a new Color record.
     * It performs the following steps:
     * 1. Validate incoming request data:
     *      - name: required string, max 255 characters
     *      - code: required string, max 50 characters (hex or color name)
     *      - active: optional boolean
     * 2. Attempt to create a new Color record with the validated data:
     *      - 'active' is determined by the presence of the checkbox in the request.
     *      - 'created_by' is set to the currently authenticated user ID.
     * 3. On success, redirect to the colors index page with a success message.
     * 4. On failure, return back with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
            'active' => 'nullable',
        ]);

        try
        {
            Color::create([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'active' => $request->has('active'),
                'created_by' => Auth::id(),
            ]);

            return redirect()->route('colors.index')->with('success', 'Color created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create color.']);
        }
    }

    /**
     * Show the form for editing the specified color.
     */
    public function edit($id)
    {
        try {
            $color = Color::findOrFail($id);

            return view('product::admin.colors.edit', [
                'title' => 'Edit Color',
                'color' => $color,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('colors.index')->withErrors(['error' => 'Color not found.']);
        }
    }

    /**
     * Update the specified color in storage.
     *
     * This method handles updating an existing Color record.
     * It performs the following steps:
     * 1. Retrieve the Color record by its ID or fail if not found.
     * 2. Validate incoming request data:
     *      - name: required string, max 255 characters
     *      - code: required string, max 50 characters (hex or color name)
     * 3. Attempt to update the Color record:
     *      - 'name' and 'code' are set from validated input.
     *      - 'active' is determined by the presence of the checkbox in the request.
     * 4. Save changes to the database.
     * 5. On success, redirect to the colors index page with a success message.
     * 6. On failure, return back with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $color = Color::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50',
        ]);

        try {
            $color->name = $validated['name'];
            $color->code = $validated['code'];
            $color->active = $request->has('active') ? 1 : 0;
            $color->save();

            return redirect()->route('colors.index')->with('success', 'Color updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update color.']);
        }
    }

    /**
     * Soft delete the specified color.
     *
     * This method handles the removal of a Color record using soft delete.
     * Steps:
     * 1. Retrieve the Color record by its ID or fail if not found.
     * 2. Perform a soft delete on the record.
     * 3. Return a JSON response indicating success.
     * 4. If an exception occurs, catch it and return a JSON error response with HTTP status 500.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $color = Color::findOrFail($id);
            $color->delete();

            return response()->json(['success' => true, 'message' => 'Color deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete color.'], 500);
        }
    }
}
