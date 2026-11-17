<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms a Product model into the JSON structure our API returns.
 */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'product',
            'id'   => $this->id,

            'attributes' => [
                'product' => $this->product,
                'description' => $this->when(
                    ! $request->routeIs(['products.index', 'users.products.index']),
                    $this->description
                ),
                'status'    => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            'relationships' => [
                'author' => [
                    'data' => [
                        'type' => 'user',
                        'id'   => $this->user_id,
                    ],
                    'links' => [
                        'self' => route('authors.show', ['author' => $this->user_id]),
                    ],
                ],
            ],

            // The author object, present only when requested with ?include=author
            'includes' => new UserResource($this->whenLoaded('author')),

            'links' => [
                'self' => route('products.show', ['product' => $this->id]),
            ],
        ];
    }
}