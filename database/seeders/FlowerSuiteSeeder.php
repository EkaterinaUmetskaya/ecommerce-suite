<?php

namespace EkaterinaUmetskaya\FlowerSuite\Database\Seeders;

use Illuminate\Database\Seeder;
use EkaterinaUmetskaya\FlowerSuite\Models\Category;
use EkaterinaUmetskaya\FlowerSuite\Models\Customer;
use EkaterinaUmetskaya\FlowerSuite\Models\Order;
use EkaterinaUmetskaya\FlowerSuite\Models\OrderItem;
use EkaterinaUmetskaya\FlowerSuite\Models\Product;
use EkaterinaUmetskaya\FlowerSuite\Models\Supplier;
use EkaterinaUmetskaya\FlowerSuite\Models\Warehouse;

class FlowerSuiteSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Букеты', 'slug' => 'bukety', 'description' => 'Готовые букеты для подарков, праздников и доставки.'],
            ['name' => 'Комнатные растения', 'slug' => 'komnatnye-rasteniya', 'description' => 'Растения для дома, офиса и учебных аудиторий.'],
            ['name' => 'Свадебная флористика', 'slug' => 'svadebnaya-floristika', 'description' => 'Букеты невесты, бутоньерки и композиции для оформления.'],
            ['name' => 'Подарочные наборы', 'slug' => 'podarochnye-nabory', 'description' => 'Цветы, открытки, сладости и декоративные аксессуары.'],
            ['name' => 'Сухоцветы', 'slug' => 'suhotsvety', 'description' => 'Долговечные композиции из сухоцветов и стабилизированных растений.'],
            ['name' => 'Флористические материалы', 'slug' => 'floristicheskie-materialy', 'description' => 'Упаковка, ленты, корзины и расходные материалы.'],
        ])->mapWithKeys(fn (array $data) => [
            $data['slug'] => Category::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data + ['cover_path' => null, 'is_active' => true]
            ),
        ]);

        $suppliers = collect([
            ['name' => 'Розовый Сад', 'contact_person' => 'Ольга Романова', 'email' => 'sales@rose-garden.local', 'phone' => '+7 900 410-10-10', 'address' => 'Москва, Цветочный проезд, 4'],
            ['name' => 'Green Line', 'contact_person' => 'Анна Белова', 'email' => 'orders@green-line.local', 'phone' => '+7 900 420-20-20', 'address' => 'Санкт-Петербург, ул. Оранжерейная, 11'],
            ['name' => 'Flora Decor', 'contact_person' => 'Ирина Лебедева', 'email' => 'info@flora-decor.local', 'phone' => '+7 900 430-30-30', 'address' => 'Казань, ул. Ботаническая, 9'],
        ])->mapWithKeys(fn (array $data) => [
            $data['name'] => Supplier::query()->updateOrCreate(
                ['email' => $data['email']],
                $data + ['is_active' => true]
            ),
        ]);

        $warehouses = collect([
            ['title' => 'Центральный салон', 'address' => 'Москва, Цветочный проезд, 10', 'latitude' => 55.7558000, 'longitude' => 37.6173000, 'capacity' => 1200],
            ['title' => 'Склад свежих цветов', 'address' => 'Санкт-Петербург, ул. Оранжерейная, 18', 'latitude' => 59.9343000, 'longitude' => 30.3351000, 'capacity' => 800],
            ['title' => 'Региональная оранжерея', 'address' => 'Казань, ул. Тепличная, 7', 'latitude' => 55.7961000, 'longitude' => 49.1064000, 'capacity' => 650],
        ])->mapWithKeys(fn (array $data) => [
            $data['title'] => Warehouse::query()->updateOrCreate(
                ['title' => $data['title']],
                $data + ['is_active' => true]
            ),
        ]);

        $customers = collect([
            ['full_name' => 'Екатерина Умецкая', 'email' => 'ekaterina.umetskaya@example.local', 'phone' => '+7 901 610-11-11', 'address' => 'Москва, ул. Сиреневая, 8'],
            ['full_name' => 'Марина Цветкова', 'email' => 'marina.tsvetkova@example.local', 'phone' => '+7 901 620-22-22', 'address' => 'Санкт-Петербург, Литейный проспект, 15'],
            ['full_name' => 'Александра Орлова', 'email' => 'alexandra.orlova@example.local', 'phone' => '+7 901 630-33-33', 'address' => 'Казань, ул. Университетская, 4'],
            ['full_name' => 'Полина Кузнецова', 'email' => 'polina.kuznetsova@example.local', 'phone' => '+7 901 640-44-44', 'address' => 'Нижний Новгород, ул. Центральная, 21'],
            ['full_name' => 'Виктория Иванова', 'email' => 'viktoria.ivanova@example.local', 'phone' => '+7 901 650-55-55', 'address' => 'Екатеринбург, ул. Мира, 10'],
        ])->mapWithKeys(fn (array $data) => [
            $data['email'] => Customer::query()->updateOrCreate(
                ['email' => $data['email']],
                $data + ['registered_at' => now()]
            ),
        ]);

        $products = collect([
            ['category' => 'bukety', 'supplier' => 'Розовый Сад', 'warehouse' => 'Центральный салон', 'name' => 'Букет Нежный рассвет', 'sku' => 'FL-BOUQUET-DAWN', 'price' => 4590, 'weight' => 1.100, 'quantity' => 16],
            ['category' => 'bukety', 'supplier' => 'Green Line', 'warehouse' => 'Склад свежих цветов', 'name' => 'Букет Весенний микс', 'sku' => 'FL-BOUQUET-SPRING', 'price' => 3890, 'weight' => 0.950, 'quantity' => 22],
            ['category' => 'komnatnye-rasteniya', 'supplier' => 'Green Line', 'warehouse' => 'Центральный салон', 'name' => 'Монстера в керамическом кашпо', 'sku' => 'PL-MONSTERA-POT', 'price' => 5290, 'weight' => 4.200, 'quantity' => 9],
            ['category' => 'komnatnye-rasteniya', 'supplier' => 'Flora Decor', 'warehouse' => 'Региональная оранжерея', 'name' => 'Фикус Бенджамина', 'sku' => 'PL-FICUS-BENJAMIN', 'price' => 3190, 'weight' => 3.600, 'quantity' => 14],
            ['category' => 'svadebnaya-floristika', 'supplier' => 'Розовый Сад', 'warehouse' => 'Центральный салон', 'name' => 'Букет невесты Лунная роза', 'sku' => 'WD-MOON-ROSE', 'price' => 8990, 'weight' => 0.850, 'quantity' => 6],
            ['category' => 'svadebnaya-floristika', 'supplier' => 'Flora Decor', 'warehouse' => 'Склад свежих цветов', 'name' => 'Бутоньерка Classic White', 'sku' => 'WD-BOUTONNIERE-WHITE', 'price' => 990, 'weight' => 0.080, 'quantity' => 35],
            ['category' => 'podarochnye-nabory', 'supplier' => 'Flora Decor', 'warehouse' => 'Центральный салон', 'name' => 'Набор Цветы и шоколад', 'sku' => 'GFT-FLOWERS-CHOCO', 'price' => 5490, 'weight' => 1.450, 'quantity' => 18],
            ['category' => 'podarochnye-nabory', 'supplier' => 'Green Line', 'warehouse' => 'Склад свежих цветов', 'name' => 'Подарочный набор Lavender Box', 'sku' => 'GFT-LAVENDER-BOX', 'price' => 4290, 'weight' => 1.200, 'quantity' => 13],
            ['category' => 'suhotsvety', 'supplier' => 'Flora Decor', 'warehouse' => 'Региональная оранжерея', 'name' => 'Композиция из лагуруса', 'sku' => 'DRY-LAGURUS-COMP', 'price' => 2490, 'weight' => 0.400, 'quantity' => 26],
            ['category' => 'suhotsvety', 'supplier' => 'Розовый Сад', 'warehouse' => 'Центральный салон', 'name' => 'Букет сухоцветов Прованс', 'sku' => 'DRY-PROVENCE', 'price' => 2990, 'weight' => 0.500, 'quantity' => 19],
            ['category' => 'floristicheskie-materialy', 'supplier' => 'Flora Decor', 'warehouse' => 'Склад свежих цветов', 'name' => 'Лента атласная пудровая', 'sku' => 'MAT-RIBBON-ROSE', 'price' => 390, 'weight' => 0.100, 'quantity' => 80],
            ['category' => 'floristicheskie-materialy', 'supplier' => 'Green Line', 'warehouse' => 'Региональная оранжерея', 'name' => 'Корзина флористическая малая', 'sku' => 'MAT-BASKET-S', 'price' => 790, 'weight' => 0.350, 'quantity' => 45],
        ])->mapWithKeys(function (array $data) use ($categories, $suppliers, $warehouses) {
            $product = Product::query()->updateOrCreate(
                ['sku' => $data['sku']],
                [
                    'category_id' => $categories[$data['category']]->id,
                    'supplier_id' => $suppliers[$data['supplier']]->id,
                    'warehouse_id' => $warehouses[$data['warehouse']]->id,
                    'name' => $data['name'],
                    'description' => 'Демонстрационный товар цветочного магазина для проверки CRUD, API и пагинации.',
                    'price' => $data['price'],
                    'currency' => 'RUB',
                    'weight' => $data['weight'],
                    'cover_path' => null,
                    'quantity' => $data['quantity'],
                    'status' => 'active',
                ]
            );

            return [$data['sku'] => $product];
        });

        $this->createOrder(
            $customers['ekaterina.umetskaya@example.local'],
            'FL-ORD-1001',
            'paid',
            'Москва, Цветочный проезд, 10',
            'Москва, ул. Сиреневая, 8',
            450,
            [
                [$products['FL-BOUQUET-DAWN'], 1],
                [$products['MAT-RIBBON-ROSE'], 2],
            ]
        );

        $this->createOrder(
            $customers['marina.tsvetkova@example.local'],
            'FL-ORD-1002',
            'new',
            'Санкт-Петербург, ул. Оранжерейная, 18',
            'Санкт-Петербург, Литейный проспект, 15',
            500,
            [
                [$products['GFT-LAVENDER-BOX'], 1],
                [$products['WD-BOUTONNIERE-WHITE'], 2],
            ]
        );

        $this->createOrder(
            $customers['alexandra.orlova@example.local'],
            'FL-ORD-1003',
            'delivered',
            'Казань, ул. Тепличная, 7',
            'Казань, ул. Университетская, 4',
            350,
            [
                [$products['PL-FICUS-BENJAMIN'], 1],
                [$products['DRY-LAGURUS-COMP'], 1],
                [$products['MAT-BASKET-S'], 3],
            ]
        );
    }

    private function createOrder(Customer $customer, string $number, string $status, string $from, string $to, float $deliveryCost, array $items): void
    {
        $order = Order::query()->updateOrCreate(
            ['number' => $number],
            [
                'customer_id' => $customer->id,
                'status' => $status,
                'currency' => 'RUB',
                'delivery_from' => $from,
                'delivery_to' => $to,
                'delivery_cost' => $deliveryCost,
                'placed_at' => now(),
            ]
        );

        $order->items()->delete();

        foreach ($items as [$product, $quantity]) {
            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $product->price,
                'quantity' => $quantity,
                'line_total' => $product->price * $quantity,
            ]);
        }

        $order->update([
            'total_amount' => $order->items()->sum('line_total') + $deliveryCost,
        ]);
    }
}
