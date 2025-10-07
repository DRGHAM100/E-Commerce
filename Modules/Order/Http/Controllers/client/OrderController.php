<?php

namespace Modules\Order\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ShippingCharge;
use Illuminate\Http\Request;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductSize;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{

    /**
     * Display a listing of orders for the authenticated client.
     *
     * Fetches all orders created by the logged-in user, orders them
     * by creation date descending, and returns a JSON response
     * containing the rendered HTML table for AJAX consumption.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $orders = Order::where('created_by', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'html' => view('order::client.orders_table', compact('orders'))->render()
            ]);

        }
        catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load orders data.'], 500);
        }
    }

    /**
     * Display the details of a specific order for the authenticated client.
     *
     * Ensures that the authenticated user is the creator of the order,
     * loads related items and their associated products, and returns
     * the order details view.
     *
     * @param int $id
     * @return \Illuminate\View\View
     *
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function show($id)
    {
        $order = Order::findOrFail($id);

        if ($order->created_by != auth()->id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('order::client.order_details', compact('order'));
    }

    /**
     * Place a new order for the authenticated user or guest.
     *
     * This method handles:
     * - Optional account creation for guest users.
     * - Cart validation and subtotal calculation.
     * - Shipping cost and discount application.
     * - Order creation and order items creation.
     * - Redirect logic based on payment method (COD vs online).
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'required|string|max:255',
            'phone'=>'required',
            'country'=>'required',
            'street_address'=>'required',
            'city'=>'required',
            'state'=>'required',
            'postcode'=>'required',
            'shipping_id'=>'required|exists:shipping_charges,id',
            'payment_method' => 'required|in:cod,paypal,stripe',
            'account_email' => $request->create_account ? 'required|email|unique:users,email' : 'nullable|email',
            'account_password' => $request->create_account ? 'required|min:6' : 'nullable',
        ]);

        try {

            if($request->create_account)
            {
                \DB::beginTransaction();

                $user = User::create([
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->account_email,
                    'password' => bcrypt($request->account_password),
                    'active' => 1,
                ]);

                // Log the user in
                auth()->login($user);

                // Send verification email
                event(new Registered($user));

                \DB::commit();
            }

            $cartItems = Cart::getContent();
            if($cartItems->isEmpty()){
                return response()->json([
                    'success'=>false,
                    'message'=>'Your cart is empty.'
                ], 400);
            }

            $subtotal = $cartItems->sum(function($item){
                return $item->price * $item->quantity;
            });

            $shipping = ShippingCharge::findOrFail($request->shipping_id);
            $shippingPrice = $shipping->price;

            $discountAmount = 0;
            if($request->coupon_code){
                $coupon = Discount::active()->where('name', $request->coupon_code)->first();
                if($coupon){
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                }

                $coupon->active = 0;
                $coupon->save();
            }

            $total = $subtotal + $shippingPrice - $discountAmount;

            $order = Order::create([
                'created_by'=> auth()->user()->id,
                'first_name'=> $request->first_name,
                'last_name'=> $request->last_name,
                'company_name'=> $request->company_name,
                'country'=> $request->country,
                'street_address'=> $request->street_address,
                'apartment'=> $request->apartment,
                'city'=> $request->city,
                'state'=> $request->state,
                'postcode'=> $request->postcode,
                'phone'=> $request->phone,
                'email'=> $request->account_email,
                'order_notes'=> $request->order_notes,
                'status' => 'pending',
                'shipping_id'=> $shipping->id,
                'shipping_amount' => $shippingPrice,
                'discount_id' => isset($coupon) ? $coupon?->id : null,
                'coupon_code'=> $request->coupon_code,
                'payment_method' => $request->payment_method,
                'subtotal'=> $subtotal,
                'discount'=> $discountAmount,
                'total'=> $total,
                'is_paid' => ($request->payment_method == "cod") ? true : false,
                'payment_data' => ($request->payment_method == "cod") ? 'Cash on delivery' : null
            ]);

            foreach(Cart::getContent() as $item)
            {
                $product_size = ProductSize::find($item->attributes?->size);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'product_price' => $item->price,
                    'color_id' => 1,
                    'color_name' => $item->attributes?->color,
                    'product_size_id' => is_numeric($item->attributes?->size) ? $item->attributes?->size : null,
                    'size_name' => $product_size?->name,
                    'size_price' => $product_size?->price,
                    'quantity' => $item->quantity,
                    'total_price' => $item->price * $item->quantity,
                ]);
            }

            $redirectUrl = route('checkout.payment') . '?order_id='. base64_encode($order->id);
            $message = "You will redirect to complete payment process!";

            if($request->payment_method == "cod")
            {
                Cart::clear();
                $redirectUrl = route('client');
                $message = "Order placed successfully!";
            }

            return response()->json([
                'success'=>true,
                'message'=> $message,
                'redirect'=> $redirectUrl
            ]);
        } catch (\Exception $e) {
            \Log::error($e);
            return response()->json([
                'success'=>false,
                'message'=>'Something went wrong, please try again later.'
            ],500);
        }
    }


    /**
     * Display the review page for a specific order.
     *
     * This method fetches the order along with its items and any reviews
     * submitted by the currently authenticated user for those products.
     * Only the user who placed the order can access this view.
     *
     * @param int $orderId  The ID of the order to review.
     * @return \Illuminate\View\View
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    public function reviewView($orderId)
    {
        $order = Order::with(['items.product.reviews' => function($q){
            $q->where('user_id', auth()->id());
        }])->findOrFail($orderId);

        if($order->created_by != auth()->id()){
            abort(403);
        }

        return view('order::client.order-review-view', compact('order'));
    }

    /**
     * Store a product review submitted by the authenticated user.
     *
     * This method validates the request data to ensure the order and product exist,
     * the rating is within 1-5, and the comment length does not exceed 1000 characters.
     * After validation, it creates a new review linked to the user, order, and product.
     *
     * @param \Illuminate\Http\Request $request  The incoming request containing review data.
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function storeReview(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'order_id' => $request->order_id,
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return response()->json(['success' => true]);
    }


}
