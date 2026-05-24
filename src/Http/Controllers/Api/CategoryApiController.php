<?php

namespace EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\Concerns\FiltersApiQuery;
use EkaterinaUmetskaya\FlowerSuite\Http\Requests\StoreCategoryRequest;
use EkaterinaUmetskaya\FlowerSuite\Http\Requests\UpdateCategoryRequest;
use EkaterinaUmetskaya\FlowerSuite\Http\Resources\CategoryCollection;
use EkaterinaUmetskaya\FlowerSuite\Http\Resources\CategoryResource;
use EkaterinaUmetskaya\FlowerSuite\Models\Category;

class CategoryApiController extends Controller
{
    use FiltersApiQuery;

    public function index(Request $request): CategoryCollection
    {
        $query = Category::query();
        $this->applyBaseFilters($query, $request);

        return new CategoryCollection($query->latest()->paginate($this->perPage($request)));
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $category = Category::query()->create($request->validated());

        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    public function show(int $id): CategoryResource
    {
        return new CategoryResource(Category::query()->findOrFail($id));
    }

    public function update(UpdateCategoryRequest $request, int $id): CategoryResource
    {
        $category = Category::query()->findOrFail($id);
        $category->update($request->validated());

        return new CategoryResource($category->refresh());
    }

    public function destroy(int $id): JsonResponse
    {
        Category::query()->findOrFail($id)->delete();

        return response()->json(['deleted' => true]);
    }
}
