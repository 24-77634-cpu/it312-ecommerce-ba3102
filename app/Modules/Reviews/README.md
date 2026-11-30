# Reviews & Ratings

> [!IMPORTANT]
> **BA-3102 · Group 5** owns this module.

## Team — Group 5

| | |
|---|---|
| Group GitHub account | `24-77634-cpu` |
| Members | 3 (names are in the class tracker) |

## Scope
Star ratings and written reviews on the product page. Only customers who bought the product can review it, once per product. Admins can hide reviews.

## Progress
**Difficulty:** Easy — starter about 25% done

> [!NOTE]
> **Already done in the starter; do not rebuild these.** Read this code first; your work builds on it.

- [x] `reviews` table and `Review` model
- [x] `getAverageRating()` and the reviews section on the product page
- [x] Checkout creates `orders`; `OrderServiceInterface::hasPurchased()` is ready to use

**Your work: Must items (graded)**
- [x] 1. Review form and `POST /products/{product}/reviews` with validation (rating 1–5)
- [x] 2. Only buyers can review (`hasPurchased`), one review per product
- [x] 3. Admin review list with hide/show (`/admin/reviews`)
- [x] 4. Move the queries out of the partial into the service + feature tests (non-buyer 403, duplicate rejected)

**Your work: Stretch items (bonus, after all Musts)**
- [x] Edit or delete your own review
- [x] Star breakdown (how many 5-star, 4-star, ...)

## Interface provided — `App\Contracts\ReviewServiceInterface`

| Method | Parameters | Returns | Status |
|---|---|---|---|
| `getAverageRating` | `int $productId` | `?float` | Done |

## Events
- Fires: none
- Listens to: none

## Dependencies used

| Module | Interface / method | Why |
|---|---|---|
| Users team | `auth`, `admin` | Who may post and moderate |
| Catalog team | product page includes the partial | Where reviews show |
| Orders team | `OrderServiceInterface::hasPurchased` | Buyers only |

## Database

| Table | Columns | Migration file |
|---|---|---|
| `reviews` | `product_id`, `user_id`, `rating`, `comment`, `is_approved` | `database/migrations/2026_01_02_001200_create_reviews_table.php` |

## Routes

| Method | URI | Name | Middleware | Action |
|---|---|---|---|---|
| `POST` | `/products/{product}/reviews` | `reviews.store` | `auth` | Store a new review for a purchased product |
| `PATCH` | `/reviews/{review}` | `reviews.update` | `auth` | Update the authenticated user's own review |
| `DELETE` | `/reviews/{review}` | `reviews.destroy` | `auth` | Delete the authenticated user's own review |
| `GET` | `/admin/reviews` | `admin.reviews.index` | `auth`, `admin` | List all reviews for admin moderation |
| `PATCH` | `/admin/reviews/{review}/toggle` | `admin.reviews.toggle` | `auth`, `admin` | Toggle `is_approved` visibility on a review |

## Setup and testing
- Manual test: open any seeded product and check the Reviews section; log in as `admin@shop.test` to moderate at `/admin/reviews`
- Automated tests: `php artisan test --filter=ReviewTest` (`tests/Feature/Reviews/ReviewTest.php`)

## Changelog

| Date | Change | PR # | Author |
|---|---|---|---|
| — | Starter code from instructor | — | Instructor |
| 2026-11-30 | Implement Reviews & Ratings module (Must 1–4, Star breakdown, Edit/delete own review, and feature tests) | — | Group 5 (`24-77634-cpu`) |
