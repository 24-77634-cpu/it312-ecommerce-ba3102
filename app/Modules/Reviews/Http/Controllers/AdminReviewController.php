<?php

namespace App\Modules\Reviews\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Reviews\Models\Review;
use App\Modules\Reviews\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminReviewController extends Controller
{
    public function __construct(
        protected ReviewService $reviewService
    ) {}

    public function index(): View
    {
        $reviews = $this->reviewService->getAllReviews();

        return view('reviews::admin.index', compact('reviews'));
    }

    public function toggle(Review $review): RedirectResponse
    {
        $this->reviewService->toggleApproval($review);

        $status = $review->is_approved ? 'shown' : 'hidden';

        return back()->with('success', "Review has been {$status}.");
    }
}
