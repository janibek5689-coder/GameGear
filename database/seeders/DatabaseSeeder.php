<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Supply;
use App\Models\User;
use App\Services\ProductImages;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Пайдаланушылар: әкімші және клиенттер
        $admin = new User([
            'name' => 'Әкімші',
            'email' => 'admin@gamegear.kz',
            'password' => 'password',
        ]);
        $admin->role = 'admin'; // role тек осылай (қолмен немесе Seeder арқылы) беріледі
        $admin->save();

        $customers = collect([
            ['Айжан Т.', 'aizhan@mail.kz'],
            ['Арман К.', 'arman@mail.kz'],
            ['Дана С.', 'dana@mail.kz'],
            ['Нұрлан Б.', 'nurlan@mail.kz'],
        ])->map(fn ($c) => User::create([
            'name' => $c[0],
            'email' => $c[1],
            'phone' => '+7 777 '.rand(100, 999).' '.rand(10, 99).' '.rand(10, 99),
            'password' => 'password',
        ]));

        // 2) Санаттар
        $cats = [];
        foreach ([
            ['Құлаққаптар', 'bi-headset'],
            ['Пернетақталар', 'bi-keyboard'],
            ['Тінтуірлер', 'bi-mouse'],
            ['Кілемшелер', 'bi-grid-3x3'],
            ['Микрофондар', 'bi-mic'],
            ['Геймпадтар', 'bi-controller'],
        ] as [$name, $icon]) {
            $cats[$name] = Category::create(['name' => $name, 'icon' => $icon]);
        }

        // 3) Тауарлар (бағалары — тест деректері)
        $items = [
            // [санат, атауы, бренд, баға, қалдық, мин.қалдық, сипаттама]
            ['Құлаққаптар', 'HyperX Cloud III', 'HyperX', 45990, 14, 5, 'Жабық типті сымды гейминг құлаққап, 53 мм драйвер, DTS Headphone:X.'],
            ['Құлаққаптар', 'SteelSeries Arctis Nova 7', 'SteelSeries', 89990, 3, 4, 'Сымсыз 2.4 ГГц + Bluetooth, 38 сағат батарея.'],
            ['Құлаққаптар', 'Razer BlackShark V2 X', 'Razer', 29990, 22, 6, 'Жеңіл (240 г), 7.1 дыбыс, киберспорт үшін.'],
            ['Құлаққаптар', 'Logitech G435', 'Logitech', 34990, 0, 4, 'Ультра жеңіл сымсыз құлаққап, Lightspeed + Bluetooth.'],
            ['Пернетақталар', 'Razer BlackWidow V4', 'Razer', 79990, 7, 3, 'Механикалық, Green свитчтер, RGB Chroma, макро пернелер.'],
            ['Пернетақталар', 'HyperX Alloy Origins Core', 'HyperX', 42990, 11, 4, 'TKL механикалық, HyperX Red свитчтер, алюминий корпус.'],
            ['Пернетақталар', 'Logitech G Pro X TKL', 'Logitech', 99990, 2, 3, 'Сымсыз TKL, GX свитчтер, турнирлік модель.'],
            ['Пернетақталар', 'Keychron K8 Pro', 'Keychron', 54990, 9, 3, 'Hot-swap, QMK/VIA, Bluetooth + сым.'],
            ['Тінтуірлер', 'Logitech G Pro X Superlight 2', 'Logitech', 74990, 5, 5, '60 г, HERO 2 сенсор, 32000 DPI, сымсыз.'],
            ['Тінтуірлер', 'Razer DeathAdder V3', 'Razer', 39990, 18, 5, 'Эргономикалық, Focus Pro 30K сенсор, 59 г.'],
            ['Тінтуірлер', 'SteelSeries Rival 3', 'SteelSeries', 14990, 30, 8, 'Бюджеттік гейминг тінтуір, TrueMove Core сенсор.'],
            ['Тінтуірлер', 'Glorious Model O 2', 'Glorious', 32990, 1, 4, 'Ұялы корпус, 59 г, BAMF 2.0 сенсор.'],
            ['Кілемшелер', 'SteelSeries QcK Heavy XXL', 'SteelSeries', 17990, 25, 5, '900×400×4 мм, мата беті.'],
            ['Кілемшелер', 'Razer Gigantus V2 L', 'Razer', 9990, 4, 6, '450×400 мм, резеңке негіз.'],
            ['Кілемшелер', 'HyperX Pulsefire Mat XL', 'HyperX', 12990, 16, 5, 'Тігілген жиектер, 900×420 мм.'],
            ['Микрофондар', 'HyperX QuadCast S', 'HyperX', 69990, 6, 2, 'USB конденсаторлық микрофон, RGB, 4 бағыт.'],
            ['Микрофондар', 'Razer Seiren Mini', 'Razer', 24990, 12, 3, 'Ықшам USB микрофон, суперкардиоида.'],
            ['Геймпадтар', 'Xbox Wireless Controller', 'Microsoft', 32990, 10, 4, 'Bluetooth, PC және Xbox үшін.'],
            ['Геймпадтар', 'DualSense', 'Sony', 37990, 3, 4, 'Хаптикалық кері байланыс, бейімделетін триггерлер.'],
        ];

        $products = [];
        foreach ($items as [$cat, $name, $brand, $price, $stock, $min, $desc]) {
            $products[] = Product::create([
                'category_id' => $cats[$cat]->id,
                'name' => $name,
                'brand' => $brand,
                'description' => $desc,
                'price' => $price,
                'stock' => $stock,
                'min_stock' => $min,
            ]);
        }

        // 4) Жеткізушілер және many-to-many байланыс
        $suppliers = collect([
            ['TechDistrib KZ', 'Ерлан М.', '+7 727 300 11 22', 'sales@techdistrib.kz', 'Алматы', 5],
            ['GameZone Supply', 'Мадина Ж.', '+7 717 250 33 44', 'info@gamezone-supply.kz', 'Астана', 7],
            ['AsiaPeriph Import', 'Ли Вэй', '+86 21 5555 0101', 'export@asiaperiph.cn', 'Шанхай', 14],
        ])->map(fn ($s) => [Supplier::create([
            'name' => $s[0], 'contact_name' => $s[1], 'phone' => $s[2], 'email' => $s[3], 'city' => $s[4],
        ]), $s[5]]);

        foreach ($products as $i => $product) {
            // әр тауарды 2 жеткізуші әкеледі, сатып алу бағасы ~ 65–80%
            foreach ([$suppliers[$i % 3], $suppliers[($i + 1) % 3]] as [$supplier, $lead]) {
                $product->suppliers()->attach($supplier->id, [
                    'purchase_price' => round($product->price * (rand(65, 80) / 100), -1),
                    'lead_days' => $lead,
                ]);
            }
        }

        // 5) Соңғы 30 күндегі тапсырыстар (статистика және ИИ-ұсыныстар үшін)
        $statuses = ['delivered', 'delivered', 'delivered', 'shipped', 'processing', 'confirmed', 'pending', 'cancelled'];
        for ($n = 0; $n < 45; $n++) {
            $customer = $customers->random();
            $date = Carbon::now()->subDays(rand(0, 29))->setTime(rand(9, 22), rand(0, 59));
            $status = $statuses[array_rand($statuses)];

            $order = Order::create([
                'user_id' => $customer->id,
                'user_name' => $customer->name,
                'phone' => $customer->phone,
                'address' => 'Алматы қ., Абай даңғ., '.rand(1, 150),
                'payment' => rand(0, 1) ? 'card' : 'cash',
                'total' => 0,
                'status' => $status,
            ]);

            $total = 0;
            // танымал тауарлар жиірек сатылады (алдыңғы 12 тауар)
            $picked = collect($products)->take(12)->random(rand(1, 3));
            foreach ($picked as $p) {
                $qty = rand(1, 2);
                $subtotal = $p->price * $qty;
                $total += $subtotal;
                $order->items()->create([
                    'product_id' => $p->id,
                    'name' => $p->name,
                    'price' => $p->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->total = $total;
            $order->created_at = $date;
            $order->updated_at = $date;
            $order->save();
        }

        // 6) Бірнеше жабдықтау жазбасы
        foreach (array_slice($products, 0, 4) as $i => $p) {
            $pivot = $p->suppliers()->first();
            Supply::create([
                'supplier_id' => $pivot->id,
                'product_id' => $p->id,
                'user_id' => $admin->id,
                'quantity' => 10,
                'unit_cost' => $pivot->pivot->purchase_price,
                'status' => $i < 2 ? 'received' : 'ordered',
                'received_at' => $i < 2 ? now()->subDays(10) : null,
            ]);
        }

        // 7) Суреттер: database/seeders/images қалтасынан автоматты түрде қосу
        [$attached] = app(ProductImages::class)->import();
        $this->command?->info('Тауар суреттері қосылды: '.count($attached));
    }
}
