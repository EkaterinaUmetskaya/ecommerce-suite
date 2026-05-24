<?php

namespace EkaterinaUmetskaya\FlowerSuite\Services\Delivery\Contracts;

use EkaterinaUmetskaya\FlowerSuite\Services\Delivery\DeliveryResult;

interface DeliveryDriver
{
    public function calculate(array|string $from, array|string $to, float $weightKg = 1.0): DeliveryResult;
}
