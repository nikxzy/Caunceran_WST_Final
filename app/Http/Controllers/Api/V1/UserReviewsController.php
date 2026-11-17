<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ReviewFilter;
use App\Http\Requests\Api\V1\ReplaceReviewRequest;
use App\Http\Requests\Api\V1\StoreReviewRequest;
use App\Http\Requests\Api\V1\UpdateReviewRequest;
use App\Http\Resources\V1\ReviewResource;
use App\Models\Review;
use App\Models\User;

/**
 * Reviews that belong to one user: /api/v1/users/{user}/reviews
 */
class UserReviewsController extends APIController
{
    /**
     * Lists only this user's reviews. All ReviewFilter parameters work here too.
     */
    public function index(User $user, ReviewFilter $filters)
    {
        return ReviewResource::collection(
            Review::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }

    /**
     * POST /api/v1/users/{user}/reviews
     * Creates a review for the user named in the URL.
     */
    public function store(StoreReviewRequest $request, User $user)
    {
        if ($this->isAble('store', Review::class)) {
            // The author comes from the URL, not from the request body
            return new ReviewResource(
                Review::create([
                    ...$request->mappedAttributes(),
                    'user_id' => $user->id,
                ])
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * PUT /api/v1/users/{user}/reviews/{review}
     * Replaces the whole review (managers only).
     */
    public function replace(ReplaceReviewRequest $request, User $user, Review $review)
    {
        if ($this->isAble('replace', $review)) {
            $review->update($request->mappedAttributes());

            return new ReviewResource($review);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * PATCH /api/v1/users/{user}/reviews/{review}
     * Updates only the fields that were sent.
     */
    public function update(UpdateReviewRequest $request, User $user, Review $review)
    {
        if ($this->isAble('update', $review)) {
            $review->update($request->mappedAttributes());

            return new ReviewResource($review);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    /**
     * DELETE /api/v1/users/{user}/reviews/{review}
     * Deletes the review. The scoped binding returns 404 if it is not this user's review.
     */
    public function destroy(User $user, Review $review)
    {
        if ($this->isAble('delete', $review)) {
            $review->delete();

            return $this->ok('Review successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}