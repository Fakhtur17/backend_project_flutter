<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $productsData = [];

        $places = Place::all(); // Ambil semua 20 tempat

        foreach ($places as $place) {
            $menuBase = [];

            switch ($place->name) {
                // ==== CAFE ====
                case 'Kopi Senja Tegal':
                    $menuBase = [
                        ['name' => 'Kopi Latte', 'price' => 20000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Espresso', 'price' => 18000],
                        ['name' => 'Chocolate Mocha', 'price' => 24000],
                        ['name' => 'Americano', 'price' => 17000],
                        ['name' => 'Caramel Macchiato', 'price' => 25000],
                    ];
                    break;
                case 'Cafe Malam Minggu':
                    $menuBase = [
                        ['name' => 'Latte', 'price' => 22000],
                        ['name' => 'Mocha', 'price' => 24000],
                        ['name' => 'Espresso', 'price' => 18000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Iced Coffee', 'price' => 20000],
                        ['name' => 'Affogato', 'price' => 25000],
                    ];
                    break;
                case 'Kopi Pagi Ceria':
                    $menuBase = [
                        ['name' => 'Kopi Tubruk', 'price' => 15000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Latte Vanilla', 'price' => 23000],
                        ['name' => 'Mocha Hazelnut', 'price' => 25000],
                        ['name' => 'Iced Latte', 'price' => 20000],
                        ['name' => 'Espresso Doppio', 'price' => 18000],
                    ];
                    break;
                case 'Cafe Senja Rindu':
                    $menuBase = [
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Latte Caramel', 'price' => 23000],
                        ['name' => 'Mocha', 'price' => 24000],
                        ['name' => 'Iced Coffee', 'price' => 20000],
                        ['name' => 'Affogato', 'price' => 25000],
                        ['name' => 'Espresso', 'price' => 18000],
                    ];
                    break;
                case 'Kopi Hujan':
                    $menuBase = [
                        ['name' => 'Espresso', 'price' => 18000],
                        ['name' => 'Latte', 'price' => 22000],
                        ['name' => 'Mocha', 'price' => 24000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Iced Latte', 'price' => 20000],
                        ['name' => 'Affogato', 'price' => 25000],
                    ];
                    break;
                case 'Cafe Pagi Bahagia':
                    $menuBase = [
                        ['name' => 'Latte', 'price' => 22000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Espresso', 'price' => 18000],
                        ['name' => 'Mocha', 'price' => 24000],
                        ['name' => 'Iced Coffee', 'price' => 20000],
                        ['name' => 'Caramel Macchiato', 'price' => 25000],
                    ];
                    break;
                case 'Cafe Senyum':
                    $menuBase = [
                        ['name' => 'Espresso', 'price' => 18000],
                        ['name' => 'Latte Vanilla', 'price' => 23000],
                        ['name' => 'Mocha Hazelnut', 'price' => 25000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Affogato', 'price' => 25000],
                        ['name' => 'Iced Coffee', 'price' => 20000],
                    ];
                    break;
                case 'Cafe Kopi Kenangan':
                    $menuBase = [
                        ['name' => 'Latte', 'price' => 22000],
                        ['name' => 'Mocha', 'price' => 24000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Espresso', 'price' => 18000],
                        ['name' => 'Caramel Macchiato', 'price' => 25000],
                        ['name' => 'Iced Latte', 'price' => 20000],
                    ];
                    break;
                case 'Cafe Aroma':
                    $menuBase = [
                        ['name' => 'Latte', 'price' => 22000],
                        ['name' => 'Mocha', 'price' => 24000],
                        ['name' => 'Espresso', 'price' => 18000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Affogato', 'price' => 25000],
                        ['name' => 'Iced Coffee', 'price' => 20000],
                    ];
                    break;
                case 'Cafe Pelangi':
                    $menuBase = [
                        ['name' => 'Espresso', 'price' => 18000],
                        ['name' => 'Latte', 'price' => 22000],
                        ['name' => 'Mocha', 'price' => 24000],
                        ['name' => 'Cappuccino', 'price' => 22000],
                        ['name' => 'Iced Latte', 'price' => 20000],
                        ['name' => 'Affogato', 'price' => 25000],
                    ];
                    break;

                // ==== RESTORAN ====
                case 'Resto Laut Bahari':
                    $menuBase = [
                        ['name' => 'Ikan Bakar', 'price' => 55000],
                        ['name' => 'Kepiting Saus Padang', 'price' => 75000],
                        ['name' => 'Udang Goreng Tepung', 'price' => 50000],
                        ['name' => 'Nasi Goreng Seafood', 'price' => 40000],
                        ['name' => 'Sate Ikan', 'price' => 45000],
                        ['name' => 'Sup Ikan', 'price' => 35000],
                    ];
                    break;
                case 'Restoran Nusantara':
                    $menuBase = [
                        ['name' => 'Ayam Goreng', 'price' => 35000],
                        ['name' => 'Nasi Goreng', 'price' => 30000],
                        ['name' => 'Sate Ayam', 'price' => 40000],
                        ['name' => 'Gado-Gado', 'price' => 25000],
                        ['name' => 'Rendang', 'price' => 50000],
                        ['name' => 'Sop Buntut', 'price' => 55000],
                    ];
                    break;
                case 'Resto Padang Asli':
                    $menuBase = [
                        ['name' => 'Rendang', 'price' => 50000],
                        ['name' => 'Sate Padang', 'price' => 45000],
                        ['name' => 'Dendeng Balado', 'price' => 40000],
                        ['name' => 'Gulai Ayam', 'price' => 35000],
                        ['name' => 'Ikan Balado', 'price' => 55000],
                        ['name' => 'Sayur Nangka', 'price' => 25000],
                    ];
                    break;
                case 'Restoran Ayam Bakar':
                    $menuBase = [
                        ['name' => 'Ayam Bakar', 'price' => 40000],
                        ['name' => 'Nasi Uduk', 'price' => 30000],
                        ['name' => 'Sate Ayam', 'price' => 35000],
                        ['name' => 'Sup Ayam', 'price' => 25000],
                        ['name' => 'Ikan Bakar', 'price' => 55000],
                        ['name' => 'Gado-Gado', 'price' => 25000],
                    ];
                    break;
                case 'Resto Laut Segar':
                    $menuBase = [
                        ['name' => 'Ikan Bakar', 'price' => 55000],
                        ['name' => 'Udang Goreng', 'price' => 50000],
                        ['name' => 'Kepiting Saus Padang', 'price' => 75000],
                        ['name' => 'Nasi Goreng Seafood', 'price' => 40000],
                        ['name' => 'Sate Ikan', 'price' => 45000],
                        ['name' => 'Sup Ikan', 'price' => 35000],
                    ];
                    break;
                case 'Restoran Selera Nusantara':
                    $menuBase = [
                        ['name' => 'Rendang', 'price' => 50000],
                        ['name' => 'Ayam Goreng', 'price' => 35000],
                        ['name' => 'Sate Ayam', 'price' => 40000],
                        ['name' => 'Gado-Gado', 'price' => 25000],
                        ['name' => 'Sup Buntut', 'price' => 55000],
                        ['name' => 'Nasi Goreng', 'price' => 30000],
                    ];
                    break;
                case 'Resto Steak House':
                    $menuBase = [
                        ['name' => 'Steak Sapi', 'price' => 75000],
                        ['name' => 'Steak Ayam', 'price' => 65000],
                        ['name' => 'French Fries', 'price' => 20000],
                        ['name' => 'Salad', 'price' => 25000],
                        ['name' => 'Soup Cream', 'price' => 30000],
                        ['name' => 'Minuman Soft Drink', 'price' => 15000],
                    ];
                    break;
                case 'Restoran Sari Laut':
                    $menuBase = [
                        ['name' => 'Ikan Bakar', 'price' => 55000],
                        ['name' => 'Udang Goreng Tepung', 'price' => 50000],
                        ['name' => 'Kepiting Saus Padang', 'price' => 75000],
                        ['name' => 'Nasi Goreng Seafood', 'price' => 40000],
                        ['name' => 'Sate Ikan', 'price' => 45000],
                        ['name' => 'Sup Ikan', 'price' => 35000],
                    ];
                    break;
                case 'Resto Bumbu Rasa':
                    $menuBase = [
                        ['name' => 'Ayam Bumbu Rasa', 'price' => 40000],
                        ['name' => 'Ikan Bakar', 'price' => 55000],
                        ['name' => 'Udang Goreng', 'price' => 50000],
                        ['name' => 'Nasi Goreng Spesial', 'price' => 40000],
                        ['name' => 'Sate Padang', 'price' => 45000],
                        ['name' => 'Sup Ayam', 'price' => 25000],
                    ];
                    break;
            }

            foreach ($menuBase as $menu) {
                $productsData[] = [
                    'place_id' => $place->id,
                    'name' => $menu['name'],
                    'price' => $menu['price'],
                    'image_url' => 'https://picsum.photos/seed/' . str_replace(' ', '', strtolower($menu['name'])) . '/400/400',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        Product::insert($productsData);
    }
}
