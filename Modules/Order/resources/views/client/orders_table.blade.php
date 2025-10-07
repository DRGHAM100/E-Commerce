@if($orders->isEmpty())
    <p>No order has been made yet.</p>
    <a href="{{ route('shop.categories') }}" class="btn btn-outline-primary-2">
        <span>GO SHOP</span><i class="icon-long-arrow-right"></i>
    </a>
@else
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Status</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->created_at->format('Y-m-d') }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ number_format($order->total, 2) }}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-primary view-order-btn"
                            data-id="{{ $order->id }}">
                        <i class="icon-eye"></i> View
                    </button>
                    @if($order->status === 'completed')
                        <button class="btn btn-sm btn-success review-btn" data-order-id="{{ $order->id }}">
                            <i class="icon-star"></i> @lang('Add Review')
                        </button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

<!-- Order Details Modal -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="orderModalLabel">Order Details</h5>
      </div>
      <div class="modal-body" id="order-modal-body">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reviews</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="review-modal-body"></div>
    </div>
  </div>
</div>


