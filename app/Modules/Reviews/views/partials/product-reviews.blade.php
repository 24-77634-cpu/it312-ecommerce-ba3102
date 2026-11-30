{{-- Included by Catalog team's product page: @include('reviews::partials.product-reviews', ['product' => $product]) --}}
@php
    $reviewService = app(\App\Modules\Reviews\Services\ReviewService::class);
    $reviews = $reviewService->getApprovedReviews($product->id);
    $average = $reviewService->getAverageRating($product->id);
    $breakdown = $reviewService->getStarBreakdown($product->id);
    $canReview = auth()->check() && $reviewService->canReview((int) auth()->id(), $product->id);
@endphp

<section class="bg-white rounded shadow p-6 mt-8">
    <h2 class="text-lg font-semibold mb-1">Reviews</h2>
    <p class="text-sm text-gray-600 mb-4">
        {{ $average ? $average . ' / 5 from ' . $reviews->count() . ' review(s)' : 'No reviews yet.' }}
    </p>

    @if($reviews->count() > 0)
        <div class="mb-6 space-y-1 text-xs text-gray-600 max-w-xs">
            @foreach($breakdown as $star => $count)
                <div class="flex items-center gap-2">
                    <span class="w-8">{{ $star }} ★</span>
                    <div class="flex-1 bg-gray-200 rounded h-2 overflow-hidden">
                        <div class="bg-gray-900 h-2" style="width: {{ ($count / $reviews->count()) * 100 }}%"></div>
                    </div>
                    <span class="w-6 text-right">{{ $count }}</span>
                </div>
            @endforeach
        </div>
    @endif

    @if($canReview)
        <form method="POST" action="{{ route('reviews.store', $product) }}" class="mb-6 border rounded p-4 bg-gray-50">
            @csrf
            <h3 class="text-sm font-semibold mb-3">Write a Review</h3>

            <div class="mb-3">
                <label for="rating" class="block text-sm font-medium mb-1">Rating (1 to 5)</label>
                <select id="rating" name="rating" required class="border rounded px-3 py-2 text-sm bg-white">
                    <option value="">Select stars...</option>
                    @for($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected(old('rating') == $i)>
                            {{ $i }} {{ $i === 1 ? 'Star' : 'Stars' }}
                        </option>
                    @endfor
                </select>
                @error('rating')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-3">
                <label for="comment" class="block text-sm font-medium mb-1">Comment (optional)</label>
                <textarea id="comment" name="comment" rows="3" maxlength="1000" placeholder="Share your experience with this product..." class="w-full border rounded px-3 py-2 text-sm bg-white">{{ old('comment') }}</textarea>
                @error('comment')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-gray-900 text-white text-sm rounded px-4 py-2">
                Submit Review
            </button>
        </form>
    @endif

    @foreach($reviews as $review)
        <div class="border-t py-3">
            <div class="flex items-center justify-between">
                <p class="text-sm">
                    <strong>{{ $review->user->name }}</strong>
                    — {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                </p>

                @if(auth()->check() && (int) auth()->id() === (int) $review->user_id)
                    <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                    </form>
                @endif
            </div>

            @if($review->comment)
                <p class="text-sm text-gray-700 mt-1">{{ $review->comment }}</p>
            @endif

            @if(auth()->check() && (int) auth()->id() === (int) $review->user_id)
                <details class="mt-2">
                    <summary class="text-xs text-gray-600 cursor-pointer hover:underline">Edit review</summary>
                    <form method="POST" action="{{ route('reviews.update', $review) }}" class="mt-2 border rounded p-3 bg-gray-50 space-y-2">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-medium mb-1">Rating</label>
                            <select name="rating" required class="border rounded px-2 py-1 text-xs bg-white">
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" @selected($review->rating === $i)>{{ $i }} Stars</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Comment</label>
                            <textarea name="comment" rows="2" maxlength="1000" class="w-full border rounded px-2 py-1 text-xs bg-white">{{ $review->comment }}</textarea>
                        </div>
                        <button type="submit" class="bg-gray-900 text-white text-xs rounded px-3 py-1">Save Changes</button>
                    </form>
                </details>
            @endif
        </div>
    @endforeach
</section>
