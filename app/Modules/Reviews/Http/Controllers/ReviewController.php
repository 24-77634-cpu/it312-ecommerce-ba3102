<?php

namespace App\Modules\Reviews\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Models\Product;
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
}
