<?php

namespace EkaterinaUmetskaya\FlowerSuite\Facades;

use Illuminate\Support\Facades\Facade;

class CurrencyRate extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'flower.currency';
    }
}
