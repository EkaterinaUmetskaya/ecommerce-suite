<?php

namespace EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\Concerns\FiltersApiQuery;
use EkaterinaUmetskaya\FlowerSuite\Http\Requests\StoreProductRequest;
use EkaterinaUmetskaya\FlowerSuite\Http\Requests\UpdateProductRequest;
use EkaterinaUmetskaya\FlowerSuite\Http\Resources\ProductCollection;
use EkaterinaUmetskaya\FlowerSuite\Http\Resources\ProductResource;
use EkaterinaUmetskaya\FlowerSuite\Models\Product;

class ProductApiController extends Controller
{
    use FiltersApiQuery;

    public function index(Request $request): ProductCollection
    {
        $query = Product::query()->with(['category', 'supplier', 'warehouse']);
        $this->applyBaseFilters($query, $request);

        return new ProductCollection($query->latest()->paginate($this->perPage($request)));
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::query()->create($request->validated());

        return (new ProductResource($product))->response()->setStatusCode(201);
    }

    public function show(int $id): ProductResource
    {
        return new ProductResource(Product::query()->with(['category', 'supplier', 'warehouse'])->findOrFail($id));
    }

    public function update(UpdateProductRequest $request, int $id): ProductResource
    {
        $product = Product::query()->findOrFail($id);
        $product->update($request->validated());

        return new ProductResource($product->refresh());
    }

    public function destroy(int $id): JsonResponse
    {
        Product::query()->findOrFail($id)->delete();

        return response()->json(['deleted' => true]);
    }
}
