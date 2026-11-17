<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ProductFilter;
use App\Http\Resources\V1\ProductResource;
use App\Models\Product;
use App\Http\Requests\Api\V1\StoreProductRequest;
use App\Http\Requests\Api\V1\ReplaceProductRequest;
use App\Http\Requests\Api\V1\UpdateProductRequest;

class ProductController extends ApiController
{
    /**
     * GET /api/v1/products
     * Returns a paginated list (15 per page). Each product is transformed by ProductResource.
     */
    public function index(ProductFilter $filters)
    {
        // Apply the filters from the URL (?status=A, ?product=*x*, ?include=author ...)
        return ProductResource::collection(
            Product::filter($filters)->paginate()
        );
    }

    /**
     * GET /api/v1/products/{product}
     */
    public function show(Product $product)
    {
        if ($this->include('author')) {
            return new ProductResource($product->load('author'));
        }

        return new ProductResource($product);
    }
    public function store(StoreProductRequest $request)
{
    // mappedAttributes() converts the nested JSON into database columns
    return new ProductResource(
        Product::create($request->mappedAttributes())
    );
}
public function destroy(Product $product)
    {
        $product->delete();

        return $this->ok('Product successfully deleted');
    }
    public function replace(ReplaceProductRequest $request, Product $product)
{
    $product->update($request->mappedAttributes());

    return new ProductResource($product);
}
public function update(UpdateProductRequest $request, Product $product)
    {
        // Ask ProductPolicy::update() (owner, or a user holding the broader ability)
        if ($this->isAble('update', $product)) {
            $product->update($request->mappedAttributes());

            return new ProductResource($product);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }
}