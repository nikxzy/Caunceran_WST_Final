<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates the body of PUT /reviews/{review}: every field is required.
 */
class ReplaceReviewRequest extends BaseReviewRequest
{
    public function authorize(): bool
    {
        // Authorization is handled by ReviewPolicy in the controller.
        return true;
    }

    /**
     * PUT replaces the whole resource, so nothing may be missing.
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

        // On PUT /users/{user}/reviews/{review} the author comes from the URL.
        if (! $this->is('api/v1/users/*')) {
            $rules['data.relationships.user.data.id'] = 'required|integer|exists:users,id';
        }

        return $rules;
    }
}
