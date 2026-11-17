<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'review',
            'id' => (string) $this->id,
            'attributes' => [
                'title' => $this->title,
                'body' => $this->body,
                'rating' => $this->rating,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'relationships' => [
                'author' => [
                    'data' => [
                        'type' => 'user',
                        'id' => (string) $this->user_id,
                    ],
                ],
            ],
            'links' => [
                'self' => route('reviews.show', ['review' => $this->id]),
            ],
        ];
    }
}