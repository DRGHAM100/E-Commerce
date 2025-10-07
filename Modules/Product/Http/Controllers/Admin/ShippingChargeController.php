<?php

namespace Modules\Product\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingCharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ShippingChargeController extends Controller
{
    /**
     * Display a listing of shipping charges or return AJAX data for DataTables.
     *
     * This method supports both standard page requests and AJAX requests for DataTables.
     *
     * Steps:
     * 1. Check if the request is an AJAX request.
     * 2. If AJAX:
     *      - Fetch all shipping charges.
     *      - Return data formatted for DataTables, including:
     *          - Index column
     *          - Status column with active/inactive icon
     *          - Action column with Edit/Delete buttons
     *      - Render columns as raw HTML where necessary.
     *      - Catch any exceptions and return JSON error with status 500.
     * 3. If not AJAX:
     *      - Return the standard view for shipping charges list.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = ShippingCharge::get();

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
                        $editUrl = route('shipping-charges.edit', $row->id);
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

        // Render the Shipping Charges list view
        return view('product::admin.shipping-charges.index', [
            'title' => 'Shipping Charge List',
        ]);
    }

    /**
     * Show the form for creating a new Shipping Charge.
     */
    public function create()
    {
        return view('product::admin.shipping-charges.create', [
            'title' => 'Add New Shipping Charge',
        ]);
    }

    /**
     * Store a newly created Shipping Charge in storage.
     *
     * This method handles the creation of a new shipping charge.
     *
     * Steps:
     * 1. Validate the incoming request:
     *      - 'name': required string, max 255 characters
     *      - 'price': required numeric, minimum 0
     *      - 'active': optional boolean
     * 2. Attempt to create a new ShippingCharge record with the validated data.
     *      - Set 'active' based on the presence of the checkbox.
     *      - Record the currently authenticated user as 'created_by'.
     * 3. On success, redirect to the shipping charges index with a success message.
     * 4. On failure (exception), redirect back with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {

        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'active' => 'nullable'
        ]);

        try {
            // Create new Shipping Charge record
            ShippingCharge::create([
                'name' => $validated['name'],
                'price' => $validated['price'],
                'active' => $request->has('active'),
                'created_by' => Auth::user()->id,
            ]);

            return redirect()->route('shipping-charges.index')->with('success', 'Shipping Charge created successfully.');
        } catch (\Exception $e) {
            // Return back with error message if creation fails
            return back()->with(['error' => 'Failed to create Shipping Charge. Please try again.']);
        }
    }

    /**
     * Show the form for editing the specified Shipping Charge.
     */
    public function edit($id)
    {
        try {
            // Find Shipping Charge or fail
            $shipping_charge = ShippingCharge::findOrFail($id);

            return view('product::admin.shipping-charges.edit', [
                'title' => 'Edit Shipping Charge',
                'shipping_charge' => $shipping_charge,
            ]);
        } catch (\Exception $e) {
            // Redirect back if shipping charge not found
            return redirect()->route('shipping-charges.index')->withErrors(['error' => 'Shipping Charge not found.']);
        }
    }

    /**
     * Update the specified Shipping Charge in storage.
     *
     * This method handles updating an existing shipping charge.
     *
     * Steps:
     * 1. Retrieve the ShippingCharge by its ID, aborting if not found.
     * 2. Validate the incoming request:
     *      - 'name': required string, max 255 characters
     *      - 'price': required numeric, minimum 0
     * 3. Attempt to update the ShippingCharge record with the validated data:
     *      - Update 'name' and 'price'.
     *      - Set 'active' based on the presence of the checkbox.
     * 4. On success, redirect to the shipping charges index with a success message.
     * 5. On failure (exception), redirect back with an error message.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Find the Shipping Charge by id
        $shipping_charge = ShippingCharge::findOrFail($id);

        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            // Update Shipping Charge fields
            $shipping_charge->name = $validated['name'];

            $shipping_charge->price = $validated['price'];

            $shipping_charge->active = $request->has('active') ? 1 : 0;

            // Save changes
            $shipping_charge->save();

            return redirect()->route('shipping-charges.index')->with('success', 'Shipping Charge updated successfully.');
        } catch (\Exception $e) {
            // Return back with error message on failure
            return back()->withErrors(['error' => 'Failed to update Shipping Charge.']);
        }
    }

    /**
     * Soft delete the specified Shipping Charge.
     *
     * This method handles the soft deletion of a shipping charge.
     *
     * Steps:
     * 1. Retrieve the ShippingCharge by its ID, aborting if not found.
     * 2. Attempt to delete the record using soft delete (does not permanently remove it from the database).
     * 3. On success, return a JSON response indicating success with a message.
     * 4. On failure (exception), return a JSON response with an error message and HTTP status 500.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            // Find the Shipping Charge and delete
            $shipping_charge = ShippingCharge::findOrFail($id);
            $shipping_charge->delete();

            return response()->json(['success' => true, 'message' => 'Shipping Charge deleted successfully.']);
        } catch (\Exception $e) {
            // Return JSON error if deletion fails
            return response()->json(['error' => 'Failed to delete Shipping Charge.'], 500);
        }
    }
}
