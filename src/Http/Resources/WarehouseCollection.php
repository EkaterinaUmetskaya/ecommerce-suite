<?php

namespace EkaterinaUmetskaya\FlowerSuite\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class WarehouseCollection extends ResourceCollection
{
    public $collects = WarehouseResource::class;

    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
            'meta' => [
                'generated_by' => 'flower-suite',
            ],
        ];
    }
}
