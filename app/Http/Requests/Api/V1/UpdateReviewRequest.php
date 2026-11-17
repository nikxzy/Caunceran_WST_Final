<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates the body of PATCH /reviews/{review}: only the fields sent are checked.
 */
class UpdateReviewRequest extends BaseReviewRequest
{
    public function authorize(): bool
    {
        // Authorization is handled by ReviewPolicy in the controller.
        return true;
    }

    /**
     * Validation rules for updating a review. "sometimes" means:
     * validate the field only when it was sent.
     */
    public function rules(): array
    {
        $rules = [
            'data' => 'sometimes|array',
            'data.attributes' => 'sometimes|array',
            'data.attributes.title' => 'sometimes|string',
            'data.attributes.body' => 'sometimes|string',
            'data.attributes.rating' => 'sometimes|integer|between:1,5',
            // Default: nobody may change the author
            'data.relationships.user.data.id' => 'prohibited',
        ];

        if ($this->user()?->tokenCan(Abilities::UpdateReview)) {
            $rules['data.relationships.user.data.id'] = 'sometimes|integer|exists:users,id';
        }

        return $rules;
    }
}
