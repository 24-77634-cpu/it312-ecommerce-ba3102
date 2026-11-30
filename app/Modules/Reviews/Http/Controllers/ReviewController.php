<?php

namespace App\Modules\Reviews\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Product;
use App\Modules\Reviews\Models\Review;
use App\Modules\Reviews\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(
        protected ReviewService $reviewService
    ) {}

    public function store(Request $request, Product $product): RedirectResponse
    {
        $userId = (int) $request->user()->id;

        if (! $this->reviewService->canReview($userId, $product->id)) {
            abort(403, 'Only verified buyers can submit one review per product.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->reviewService->createReview(
            $userId,
            $product->id,
            (int) $validated['rating'],
            $validated['comment'] ?? null
        );

        return back()->with('success', 'Thank you! Your review has been posted.');
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $userId = (int) $request->user()->id;
        abort_unless((int) $review->user_id === $userId, 403, 'You can only edit your own review.');

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->reviewService->updateReview(
            $review,
            $userId,
            (int) $validated['rating'],
            $validated['comment'] ?? null
        );

        return back()->with('success', 'Your review has been updated.');
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        $userId = (int) $request->user()->id;
        $this->reviewService->deleteReview($review, $userId);

        return back()->with('success', 'Your review has been deleted.');
    }
}
