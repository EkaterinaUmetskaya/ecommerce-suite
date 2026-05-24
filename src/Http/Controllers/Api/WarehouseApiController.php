<?php

namespace EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\Concerns\FiltersApiQuery;
use EkaterinaUmetskaya\FlowerSuite\Http\Requests\StoreWarehouseRequest;
use EkaterinaUmetskaya\FlowerSuite\Http\Requests\UpdateWarehouseRequest;
use EkaterinaUmetskaya\FlowerSuite\Http\Resources\WarehouseCollection;
use EkaterinaUmetskaya\FlowerSuite\Http\Resources\WarehouseResource;
use EkaterinaUmetskaya\FlowerSuite\Models\Warehouse;

class WarehouseApiController extends Controller
{
    use FiltersApiQuery;

    public function index(Request $request): WarehouseCollection
    {
        $query = Warehouse::query();
        $this->applyBaseFilters($query, $request);

        return new WarehouseCollection($query->latest()->paginate($this->perPage($request)));
    }

    public function store(StoreWarehouseRequest $request): JsonResponse
    {
        $warehouse = Warehouse::query()->create($request->validated());

        return (new WarehouseResource($warehouse))->response()->setStatusCode(201);
    }

    public function show(int $id): WarehouseResource
    {
        return new WarehouseResource(Warehouse::query()->findOrFail($id));
    }

    public function update(UpdateWarehouseRequest $request, int $id): WarehouseResource
    {
        $warehouse = Warehouse::query()->findOrFail($id);
        $warehouse->update($request->validated());

        return new WarehouseResource($warehouse->refresh());
    }

    public function destroy(int $id): JsonResponse
    {
        Warehouse::query()->findOrFail($id)->delete();

        return response()->json(['deleted' => true]);
    }
}
