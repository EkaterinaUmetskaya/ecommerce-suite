<?php

namespace EkaterinaUmetskaya\FlowerSuite\Http\Controllers;

use Illuminate\Routing\Controller;
use EkaterinaUmetskaya\FlowerSuite\Models\Category;
use EkaterinaUmetskaya\FlowerSuite\Models\Customer;
use EkaterinaUmetskaya\FlowerSuite\Models\Order;
use EkaterinaUmetskaya\FlowerSuite\Models\Product;
use EkaterinaUmetskaya\FlowerSuite\Models\Supplier;
use EkaterinaUmetskaya\FlowerSuite\Models\Warehouse;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('flower-suite::dashboard', [
            'counts' => [
                'Товары' => Product::query()->count(),
                'Категории' => Category::query()->count(),
                'Поставщики' => Supplier::query()->count(),
                'Клиенты' => Customer::query()->count(),
                'Склады' => Warehouse::query()->count(),
                'Заказы' => Order::query()->count(),
            ],
        ]);
    }
}
