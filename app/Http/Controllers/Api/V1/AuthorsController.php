<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AuthorFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

class AuthorsController extends ApiController
{
    /**
     * GET /api/v1/authors
     * Lists only users who own at least one product, 15 per page.
     */
    public function index(AuthorFilter $filters)
    {
        return UserResource::collection(
            User::has('products')->filter($filters)->paginate()
        );
    }

    /**
     * GET /api/v1/authors/{author}
     */
    public function show(User $author)
    {
        return new UserResource($author);
    }
}