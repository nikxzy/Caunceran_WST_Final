<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ReviewFilter;
use App\Http\Requests\Api\V1\ReplaceReviewRequest;
use App\Http\Requests\Api\V1\StoreReviewRequest;
use App\Http\Requests\Api\V1\UpdateReviewRequest;
use App\Http\Resources\V1\ReviewResource;
use App\Models\Review;

class ReviewController extends ApiController
{
    /**
     * GET /api/v1/reviews
     * Returns a paginated list (15 per page). Each review is transformed by ReviewResource.
     */
    public function index(ReviewFilter $filters)
    {
        // Apply the filters from the URL (?rating=5, ?title=*great*, ?include=author ...)
        return ReviewResource::collection(
            Review::filter($filters)->paginate()
        );
    }

    /**
     * GET /api/v1/reviews/{review}
     */
    public function show(Review $review)
    {
        if ($this->include('author')) {
            return new ReviewResource($review->load('author'));
        }

        return new ReviewResource($review);
    }

    /**
     * POST /api/v1/reviews
     */
    public function store(StoreReviewRequest $request)
    {
        // Ask ReviewPolicy::store() (checks the ability stored in the token)
        if ($this->isAble('store', Review::class)) {
            return new ReviewResource(
                Review::create($request->mappedAttributes())
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * PUT /api/v1/reviews/{review}
     */
    public function replace(ReplaceReviewRequest $request, Review $review)
    {
        if ($this->isAble('replace', $review)) {
            $review->update($request->mappedAttributes());

            return new ReviewResource($review);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * PATCH /api/v1/reviews/{review}
     */
    public function update(UpdateReviewRequest $request, Review $review)
    {
        // Ask ReviewPolicy::update() (owner, or a user holding the broader ability)
        if ($this->isAble('update', $review)) {
            $review->update($request->mappedAttributes());

            return new ReviewResource($review);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * DELETE /api/v1/reviews/{review}
     */
    public function destroy(Review $review)
    {
        if ($this->isAble('delete', $review)) {
            $review->delete();

            return $this->ok('Review successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}
