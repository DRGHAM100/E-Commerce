@foreach($reviews as $review)
    <div class="review mb-4">
        <div class="row no-gutters">
            <div class="col-auto text-center me-3">
                <h4><a href="#">{{ $review->user->name ?? 'Anonymous' }}</a></h4>
                <div class="ratings-container mb-1">
                    <div class="ratings">
                        <div class="ratings-val" style="width: {{ ($review->rating / 5) * 100 }}%;"></div>
                    </div>
                </div>
                <span class="review-date">{{ $review->created_at->diffForHumans() }}</span>
            </div><!-- End .col -->

            <div class="col">
                <h4>{{ $review->title ?? 'Review' }}</h4>
                <div class="review-content">
                    <p>{{ $review->comment }}</p>
                </div>
            </div><!-- End .col-auto -->
        </div><!-- End .row -->
    </div><!-- End .review -->
@endforeach
