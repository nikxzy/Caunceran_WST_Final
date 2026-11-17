<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Shared by every review request (store, replace, update).
 */
class BaseReviewRequest extends FormRequest
{
    /**
     * Converts the nested JSON:API payload into database columns.
     * Only keys that were actually sent are returned, which is what makes PATCH work.
     *
     * Example: data.attributes.title -> title
     */
    public function mappedAttributes(array $otherAttributes = []): array
    {
        // JSON path in the request => column in the reviews table
        $attributeMap = array_merge([
            'data.attributes.title' => 'title',
            'data.attributes.body' => 'body',
            'data.attributes.rating' => 'rating',
            'data.relationships.user.data.id' => 'user_id',
        ], $otherAttributes);

        $attributesToUpdate = [];

        foreach ($attributeMap as $key => $attribute) {
            // Keep the value only if the client sent that field
            if ($this->has($key)) {
                $attributesToUpdate[$attribute] = $this->input($key);
            }
        }

        return $attributesToUpdate;
    }

    /**
     * Custom validation messages. The key format is "field.rule".
     */
    public function messages(): array
    {
        return [
            'data.attributes.rating.between' => 'The data.attributes.rating value must be between 1 and 5.',
        ];
    }
}
