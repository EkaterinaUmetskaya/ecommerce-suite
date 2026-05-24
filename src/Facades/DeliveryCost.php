<?php

namespace EkaterinaUmetskaya\FlowerSuite\Facades;

use Illuminate\Support\Facades\Facade;

class DeliveryCost extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'flower.delivery';
    }
}
