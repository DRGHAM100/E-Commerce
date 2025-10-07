<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class DiscountController extends Controller
{
    /**
     * Display a listing of discounts or return AJAX data for DataTables.
     *
     * This method handles both normal HTTP requests and AJAX requests:
     * 1. If the request is AJAX:
     *    - Retrieve all Discount records.
     *    - Format the data for DataTables, including:
     *       • Index column
     *       • Status column with icons indicating active/inactive state
     *       • Action column with Edit and Delete buttons
     *    - Return the JSON response for DataTables.
     *    - Catch exceptions and return a JSON error response if something fails.
     * 2. If the request is not AJAX:
     *    - Render the discounts index view with the page title.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = Discount::get();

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
                        $editUrl = route('discounts.edit', $row->id);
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

        // Render the Discounts list view
        return view('product::admin.discounts.index', [
            'title' => 'Discounts List',
        ]);
    }

    /**
     * Show the form for creating a new Discount.
     */
    public function create()
    {
        return view('product::admin.discounts.create', [
            'title' => 'Add New Discount',
        ]);
    }

    /**
     * Store a newly created Discount in storage.
     *
     * This method handles the creation of a new discount record:
     * 1. Validate the incoming request data:
     *    - name: required, string, max 255 characters
     *    - type: required, either 'fixed' or 'percent'
     *    - amount: required, numeric, minimum 0
     *    - active: optional boolean
     *    - expired_at: optional date, must be in the future
     * 2. Attempt to create the Discount record in the database with:
     *    - The validated fields
     *    - The active status derived from the checkbox presence
     *    - The ID of the currently authenticated user as created_by
     * 3. Return a redirect to the discounts index page with a success message.
     * 4. Catch any exceptions and return back with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:fixed,percent',
            'amount' => 'required|numeric|min:0',
            'active' => 'nullable',
            'expired_at' => 'nullable|date|after:now',
        ]);

        try {
            // Create new Discount record
            Discount::create([
                'name' => $validated['name'],
                'type'  => $validated['type'],
                'amount' => $validated['amount'],
                'active' => $request->has('active'),
                'expired_at' => $validated['expired_at'],
                'created_by' => Auth::user()->id,
            ]);

            return redirect()->route('discounts.index')->with('success', 'Discount created successfully.');
        } catch (\Exception $e) {
            // Return back with error message if creation fails
            return back()->with(['error' => 'Failed to create Discount. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified discount.
     */
    public function edit($id)
    {
        try {
            // Find discount or fail
            $discount = Discount::findOrFail($id);

            return view('product::admin.discounts.edit', [
                'title' => 'Edit Discount',
                'discount' => $discount,
            ]);
        } catch (\Exception $e) {
            // Redirect back if discount not found
            return redirect()->route('discounts.index')->withErrors(['error' => 'Discount not found.']);
        }
    }

    /**
     * Update the specified Discount in storage.
     *
     * This method handles updating an existing discount record:
     * 1. Retrieve the Discount by its ID or fail if not found.
     * 2. Validate the incoming request data:
     *    - name: required, string, max 255 characters
     *    - type: required, either 'fixed' or 'percent'
     *    - amount: required, numeric, minimum 0
     *    - expired_at: optional date, must be in the future
     * 3. Update the Discount fields:
     *    - name, type, amount
     *    - expired_at: set to null if not provided
     *    - active: derived from the presence of the checkbox
     * 4. Save the changes to the database.
     * 5. Return a redirect to the discounts index page with a success message.
     * 6. Catch any exceptions and return back with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Find the Discount by id
        $discount = Discount::findOrFail($id);

        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:fixed,percent',
            'amount' => 'required|numeric|min:0',
            'expired_at' => 'nullable|date|after:now',
        ]);

        try {
            // Update Discount fields
            $discount->name = $validated['name'];

            $discount->type = $validated['type'];

            $discount->amount = $validated['amount'];

            $discount->expired_at = !empty($validated['expired_at']) ? $validated['expired_at'] : null;

            $discount->active = $request->has('active') ? 1 : 0;

            // Save changes
            $discount->save();

            return redirect()->route('discounts.index')->with('success', 'Discount updated successfully.');
        } catch (\Exception $e) {
            // Return back with error message on failure
            return back()->withErrors(['error' => 'Failed to update Discount.']);
        }
    }

    /**
     * Soft delete the specified Discount.
     *
     * This method handles the soft deletion of a Discount record:
     * 1. Retrieve the Discount by its ID or fail if not found.
     * 2. Perform a soft delete using Eloquent's `delete()` method.
     * 3. Return a JSON response indicating success.
     * 4. Catch any exceptions and return a JSON error response with HTTP status 500.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            // Find the discount and delete
            $discount = Discount::findOrFail($id);
            $discount->delete();

            return response()->json(['success' => true, 'message' => 'Discount deleted successfully.']);
        } catch (\Exception $e) {
            // Return JSON error if deletion fails
            return response()->json(['error' => 'Failed to delete Discount.'], 500);
        }
    }
}
