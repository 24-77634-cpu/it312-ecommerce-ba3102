<?php

namespace App\Modules\Reviews\Services;

use App\Contracts\OrderServiceInterface;
use App\Contracts\ReviewServiceInterface;
use App\Modules\Reviews\Models\Review;
use Illuminate\Database\Eloquent\Collection;

class ReviewService implements ReviewServiceInterface
{
    public function __construct(
        protected OrderServiceInterface $orderService
    ) {}

    public function getAverageRating(int $productId): ?float
    {
        $average = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->avg('rating');

        return $average !== null ? round((float) $average, 1) : null;
    }

    public function getApprovedReviews(int $productId): Collection
    {
        return Review::with('user')
            ->where('product_id', $productId)
            ->where('is_approved', true)
            ->latest()
            ->get();
    }

    public function getAllReviews(): Collection
    {
        return Review::with(['user', 'product'])
            ->latest()
            ->get();
    }

    public function getStarBreakdown(int $productId): array
    {
        $counts = Review::where('product_id', $productId)
            ->where('is_approved', true)
            ->selectRaw('rating, COUNT(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->toArray();

        $breakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $breakdown[$star] = (int) ($counts[$star] ?? 0);
        }

        return $breakdown;
    }

    public function hasReviewed(int $userId, int $productId): bool
    {
        return Review::where('product_id', $productId)
            ->where('user_id', $userId)
            ->exists();
    }

    public function canReview(int $userId, int $productId): bool
    {
        return $this->orderService->hasPurchased($userId, $productId)
            && ! $this->hasReviewed($userId, $productId);
    }

    public function createReview(int $userId, int $productId, int $rating, ?string $comment = null): Review
    {
        abort_unless($this->canReview($userId, $productId), 403, 'You are not eligible to review this product.');

        return Review::create([
            'product_id' => $productId,
            'user_id' => $userId,
            'rating' => $rating,
            'comment' => $comment,
            'is_approved' => true,
        ]);
    }

    public function updateReview(Review $review, int $userId, int $rating, ?string $comment = null): Review
    {
        abort_unless((int) $review->user_id === $userId, 403, 'You can only edit your own review.');

        $review->update([
            'rating' => $rating,
            'comment' => $comment,
        ]);

        return $review;
    }

    public function deleteReview(Review $review, int $userId): void
    {
        abort_unless((int) $review->user_id === $userId, 403, 'You can only delete your own review.');

        $review->delete();
    }

    public function toggleApproval(Review $review): Review
    {
        $review->update([
            'is_approved' => ! $review->is_approved,
        ]);

        return $review;
    }
}
