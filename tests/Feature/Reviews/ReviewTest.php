<?php

namespace Tests\Feature\Reviews;

use App\Contracts\OrderServiceInterface;
use App\Models\User;
use App\Modules\Catalog\Models\Product;
use App\Modules\Reviews\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_verified_buyer_can_submit_review_once(): void
    {
        $buyer = User::factory()->create(['role' => 'customer']);
        $product = Product::first();

        $this->mock(OrderServiceInterface::class)
            ->shouldReceive('hasPurchased')
            ->with($buyer->id, $product->id)
            ->andReturn(true);

        $this->actingAs($buyer)
            ->post(route('reviews.store', $product), ['rating' => 5, 'comment' => 'Great quality product!'])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $buyer->id,
            'rating' => 5,
            'is_approved' => true,
        ]);

        $this->actingAs($buyer)
            ->post(route('reviews.store', $product), ['rating' => 4, 'comment' => 'Duplicate'])
            ->assertForbidden();
    }

    public function test_non_buyer_cannot_submit_review(): void
    {
        $nonBuyer = User::factory()->create(['role' => 'customer']);
        $product = Product::first();

        $this->mock(OrderServiceInterface::class)
            ->shouldReceive('hasPurchased')
            ->with($nonBuyer->id, $product->id)
            ->andReturn(false);

        $this->actingAs($nonBuyer)
            ->post(route('reviews.store', $product), ['rating' => 5, 'comment' => 'Never bought this'])
            ->assertForbidden();
    }

    public function test_review_validation_rejects_invalid_rating(): void
    {
        $buyer = User::factory()->create(['role' => 'customer']);
        $product = Product::first();

        $this->mock(OrderServiceInterface::class)
            ->shouldReceive('hasPurchased')
            ->with($buyer->id, $product->id)
            ->andReturn(true);

        $this->actingAs($buyer)
            ->post(route('reviews.store', $product), ['rating' => 6, 'comment' => 'Invalid'])
            ->assertSessionHasErrors('rating');
    }

    public function test_buyer_can_edit_and_delete_own_review_only(): void
    {
        $owner = User::where('email', 'customer@shop.test')->first();
        $otherUser = User::factory()->create(['role' => 'customer']);
        $review = Review::where('user_id', $owner->id)->first();

        $this->actingAs($otherUser)->patch(route('reviews.update', $review), ['rating' => 1])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('reviews.destroy', $review))->assertForbidden();

        $this->actingAs($owner)->patch(route('reviews.update', $review), ['rating' => 3, 'comment' => 'Updated'])->assertRedirect();
        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'rating' => 3, 'comment' => 'Updated']);

        $this->actingAs($owner)->delete(route('reviews.destroy', $review))->assertRedirect();
        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    public function test_admin_can_hide_and_show_reviews(): void
    {
        $admin = User::where('email', 'admin@shop.test')->first();
        $customer = User::where('email', 'customer@shop.test')->first();
        $review = Review::first();

        $this->actingAs($customer)->get(route('admin.reviews.index'))->assertForbidden();
        $this->actingAs($customer)->patch(route('admin.reviews.toggle', $review))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk();
        $this->actingAs($admin)->patch(route('admin.reviews.toggle', $review))->assertRedirect();
        $this->assertFalse($review->fresh()->is_approved);

        $this->get(route('catalog.show', $review->product))->assertDontSee($review->comment);
    }
}
