<div class="list-group">
@foreach($order->items as $item)
    @php
        $review = $item->product->reviews->where('user_id', auth()->id())->first();
    @endphp

    <div class="list-group-item mb-3 p-3 border rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">{{ $item->product->title }}</h6>
            <span class="badge bg-secondary">{{ $item->total_price }}$</span>
        </div>

        @if($review)
            <div class="mb-2">
                <span class="text-warning">⭐ {{ $review->rating }}/5</span>
                <p class="mb-0">{{ $review->comment }}</p>
            </div>
        @else
            <form class="review-form" data-product="{{ $item->product->id }}" data-order="{{ $order->id }}">
                <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <div class="mb-2">
                    <label class="form-label fw-bold">Rating</label>
                    <select name="rating" class="form-control" required>
                        <option value="5">⭐⭐⭐⭐⭐</option>
                        <option value="4">⭐⭐⭐⭐</option>
                        <option value="3">⭐⭐⭐</option>
                        <option value="2">⭐⭐</option>
                        <option value="1">⭐</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold">Comment</label>
                    <textarea name="comment" class="form-control" rows="2" placeholder="Write your review..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm mt-2">Submit Review</button>
            </form>
        @endif
    </div>
@endforeach
</div>
