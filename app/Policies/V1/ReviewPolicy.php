<?php

namespace App\Policies\V1;

use App\Models\Review;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
 * Authorization rules for reviews. Each method returns true (allowed) or false (denied).
 * The rules read the abilities stored in the user's JWT.
 */
class ReviewPolicy
{
    /**
     * May this user create a review? Needs the broad or the "own" create ability.
     */
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateReview)
            || $user->tokenCan(Abilities::CreateOwnReview);
    }

    /**
     * May this user update this review (PATCH)?
     */
    public function update(User $user, Review $review): bool
    {
        // Broad ability: any review
        if ($user->tokenCan(Abilities::UpdateReview)) {
            return true;
        }

        // "Own" ability: only a review the user owns
        if ($user->tokenCan(Abilities::UpdateOwnReview)) {
            return $user->id === $review->user_id;
        }

        return false;
    }

    /**
     * May this user replace this review (PUT)? Managers only.
     */
    public function replace(User $user, Review $review): bool
    {
        return $user->tokenCan(Abilities::ReplaceReview);
    }

    /**
     * May this user delete this review (DELETE)?
     */
    public function delete(User $user, Review $review): bool
    {
        if ($user->tokenCan(Abilities::DeleteReview)) {
            return true;
        }

        if ($user->tokenCan(Abilities::DeleteOwnReview)) {
            return $user->id === $review->user_id;
        }

        return false;
    }
}
