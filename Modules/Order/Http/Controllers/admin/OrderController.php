<?php

namespace Modules\Order\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\OrderStatusUpdatedMail;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    /**
     * Display a listing of orders or return AJAX data for DataTables.
     *
     * This method handles both standard page requests and AJAX requests for DataTables.
     * It formats the order data including customer name, order date, status icons,
     * and action buttons for viewing, updating status, or deleting an order.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                $data = \DB::table('orders')->whereNull('deleted_at')->orderByDesc('id')->get();

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('name', function ($row) {
                        return $row->first_name. ' '. $row->last_name;
                    })
                    ->addColumn('order_date', function ($row) {
                        return Carbon::parse($row->created_at)->format("Y-m-d");
                    })
                    ->addColumn('status', function ($row) {
                        switch ($row->status) {
                            case 'completed':
                                return '<i class="bi bi-check-circle-fill text-success" title="Completed"></i>';
                            case 'pending':
                                return '<i class="bi bi-x-circle-fill text-warning" title="Pending"></i>';
                            case 'inprogress':
                                return '<i class="bi bi-hourglass-split text-info" title="In Progress"></i>';
                            case 'delivered':
                                return '<i class="bi bi-truck text-primary" title="Delivered"></i>';
                            case 'canceled':
                                return '<i class="bi bi-x-circle-fill text-danger" title="Canceled"></i>';
                            default:
                                return '<i class="bi bi-question-circle text-muted" title="Unknown"></i>';
                        }
                    })
                    ->addColumn('action', function ($row) {
                        $showUrl = route('my-orders.show', $row->id);
                        return '
                            <div class="d-flex gap-1">
                                <a href="'.$showUrl.'" class="btn btn-primary btn-sm">View</a>
                                <button class="btn btn-warning btn-sm open-status-modal text-white" data-id="'.$row->id.'" data-status="'.$row->status.'">Status</button>
                                <button type="button" class="btn btn-danger btn-sm delete-btn" data-id="'.$row->id.'">Delete</button>
                            </div>
                        ';
                    })
                    ->rawColumns(['status', 'action'])
                    ->make(true);

            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to load orders data.'], 500);
            }
        }

        return view('order::admin.orders.index', [
            'title' => 'Orders List',
        ]);
    }

    /**
     * Display the specified order details.
     *
     * @param  int  $id  The ID of the order to display.
     * @return \Illuminate\View\View
     *
     * This method retrieves a single order by its ID and
     * passes it to the 'show' view for display.
     */
    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('order::admin.orders.show', [
            'title' => 'Order Details',
            'order' => $order
        ]);
    }

    /**
     * Store a newly created order in storage.
     *
     * This method validates the request data, creates a new order record
     * associated with the currently authenticated user, and handles exceptions.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'total_amount' => 'required|numeric',
            'status' => 'required|string|in:pending,completed,cancelled',
            'description' => 'nullable|string',
        ]);

        try {
            Order::create(array_merge($validated, [
                'created_by' => Auth::user()->id,
            ]));

            return redirect()->route('orders.index')->with('success', 'Order created successfully.');
        } catch (\Exception $e) {
            return back()->with(['error' => 'Failed to create order. Please try again.']);
        }
    }

    /**
     * Update the status of a specific order.
     *
     * Validates the new status, updates the order record,
     * and optionally sends a notification email to the customer.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,inprogress,completed,delivered,canceled',
        ]);

        $order = Order::where('id', $id)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        $order->update([
            'status' => $request->status
        ]);

        if (!empty($order->email)) {
            Mail::to($order->email)->send(new OrderStatusUpdatedMail($order, $request->status));
        }

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'status'  => $request->status,
        ]);
    }


    /**
     * Soft delete a specific order along with its items.
     *
     * Uses Eloquent's soft delete functionality and ensures
     * related order items are also deleted.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->items()->delete();
            $order->delete();

            return response()->json(['success' => true, 'message' => 'Order deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete order.'], 500);
        }
    }
}
