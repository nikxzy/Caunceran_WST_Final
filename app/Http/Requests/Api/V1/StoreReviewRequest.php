<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates the body of POST /reviews and POST /users/{user}/reviews.
 */
class StoreReviewRequest extends BaseReviewRequest
{
    /**
     * Who may send this request is decided by ReviewPolicy, so this class always allows it.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating a review.
     */
    public function rules(): array
    {
        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.title' => 'required|string',
            'data.attributes.body' => 'required|string',
            'data.attributes.rating' => 'required|integer|between:1,5',
        ];

        // On POST /users/{user}/reviews the author comes from the URL.
        if (! $this->is('api/v1/users/*')) {
            $rules['data.relationships.user.data.id'] = $this->authorRule();
        }

        return $rules;
    }

    /**
     * Only a user holding the broad create ability may write a review
     * on behalf of somebody else.
     */
    protected function authorRule(): string
    {
        $rule = 'required|integer|exists:users,id';

        $user = $this->user();

        if ($user && ! $user->tokenCan(Abilities::CreateReview)) {
            $rule .= '|size:' . $user->id;
        }

        return $rule;
    }
}
