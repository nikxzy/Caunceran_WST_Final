<?php

namespace App\Http\Requests\Api\V1;


use App\Permissions\V1\Abilities;
/**
 * Validates the body of POST /products and POST /users/{user}/products.
 */
class StoreProductRequest extends BaseProductRequest
{
    /**
     * Who may send this request is decided later by ProductPolicy (Step 19),
     * so this class always allows it.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating a product.
     */
 public function rules(): array
    {
        $userIdAttr = $this->is('api/v1/authors/*')
            ? 'data.relationships.user.data.id'
            : 'user';

        $user = $this->user();
        $userRule = 'required|integer|exists:users,id';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.product' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            // Null-safe: direct $userRule muna kapag null si $user
            $userIdAttr => $user ? $userRule . '|size:' . $user->id : $userRule,
        ];

        // Null-safe operator (?->) para sa tokenCan
        if ($user?->tokenCan(Abilities::CreateProduct)) {
            $rules[$userIdAttr] = $userRule;
        }

        return $rules;
    }
}