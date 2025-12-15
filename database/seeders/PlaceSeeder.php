<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    public function run(): void
    {
         // matikan cek foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Place::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        Place::insert([
            [
                'name' => 'Kopi Senja Tegal',
                'type' => 'cafe',
                'address' => 'Jl. Mawar No. 10, Tegal',
                'open_hours' => '09.00 - 23.00',
                'rating' => 4.7,
                'image_url' => 'https://picsum.photos/seed/senja/800/400',
            ],
            [
                'name' => 'Cafe Malam Minggu',
                'type' => 'cafe',
                'address' => 'Jl. Kenanga No. 3, Tegal',
                'open_hours' => '15.00 - 00.00',
                'rating' => 4.3,
                'image_url' => 'https://picsum.photos/seed/malam/800/400',
            ],
            [
                'name' => 'Kopi Pagi Ceria',
                'type' => 'cafe',
                'address' => 'Jl. Melati No. 7, Tegal',
                'open_hours' => '08.00 - 20.00',
                'rating' => 4.6,
                'image_url' => 'https://picsum.photos/seed/pagi/800/400',
            ],
            [
                'name' => 'Resto Laut Bahari',
                'type' => 'restaurant',
                'address' => 'Jl. Pantai No. 5, Tegal',
                'open_hours' => '10.00 - 22.00',
                'rating' => 4.5,
                'image_url' => 'https://picsum.photos/seed/laut/800/400',
            ],
            [
                'name' => 'Restoran Nusantara',
                'type' => 'restaurant',
                'address' => 'Jl. Merdeka No. 1, Tegal',
                'open_hours' => '11.00 - 21.00',
                'rating' => 4.8,
                'image_url' => 'https://picsum.photos/seed/nusantara/800/400',
            ],
            [
                'name' => 'Cafe Senja Rindu',
                'type' => 'cafe',
                'address' => 'Jl. Anggrek No. 8, Tegal',
                'open_hours' => '07.00 - 22.00',
                'rating' => 4.4,
                'image_url' => 'https://picsum.photos/seed/rindu/800/400',
            ],
            [
                'name' => 'Kopi Hujan',
                'type' => 'cafe',
                'address' => 'Jl. Dahlia No. 4, Tegal',
                'open_hours' => '09.00 - 21.00',
                'rating' => 4.5,
                'image_url' => 'https://picsum.photos/seed/hujan/800/400',
            ],
            [
                'name' => 'Resto Padang Asli',
                'type' => 'restaurant',
                'address' => 'Jl. Melati No. 12, Tegal',
                'open_hours' => '10.00 - 22.00',
                'rating' => 4.7,
                'image_url' => 'https://picsum.photos/seed/padang/800/400',
            ],
            [
                'name' => 'Restoran Ayam Bakar',
                'type' => 'restaurant',
                'address' => 'Jl. Cemara No. 9, Tegal',
                'open_hours' => '11.00 - 22.00',
                'rating' => 4.6,
                'image_url' => 'https://picsum.photos/seed/ayam/800/400',
            ],
            [
                'name' => 'Cafe Pagi Bahagia',
                'type' => 'cafe',
                'address' => 'Jl. Melati No. 15, Tegal',
                'open_hours' => '07.00 - 20.00',
                'rating' => 4.2,
                'image_url' => 'https://picsum.photos/seed/bahagia/800/400',
            ],
            [
                'name' => 'Resto Laut Segar',
                'type' => 'restaurant',
                'address' => 'Jl. Pantai No. 15, Tegal',
                'open_hours' => '10.00 - 22.00',
                'rating' => 4.4,
                'image_url' => 'https://picsum.photos/seed/segar/800/400',
            ],
            [
                'name' => 'Cafe Senyum',
                'type' => 'cafe',
                'address' => 'Jl. Kenanga No. 12, Tegal',
                'open_hours' => '08.00 - 21.00',
                'rating' => 4.5,
                'image_url' => 'https://picsum.photos/seed/senyum/800/400',
            ],
            [
                'name' => 'Restoran Selera Nusantara',
                'type' => 'restaurant',
                'address' => 'Jl. Merpati No. 6, Tegal',
                'open_hours' => '11.00 - 22.00',
                'rating' => 4.8,
                'image_url' => 'https://picsum.photos/seed/selera/800/400',
            ],
            [
                'name' => 'Cafe Kopi Kenangan',
                'type' => 'cafe',
                'address' => 'Jl. Melati No. 20, Tegal',
                'open_hours' => '07.00 - 21.00',
                'rating' => 4.3,
                'image_url' => 'https://picsum.photos/seed/kenangan/800/400',
            ],
            [
                'name' => 'Resto Steak House',
                'type' => 'restaurant',
                'address' => 'Jl. Cemara No. 15, Tegal',
                'open_hours' => '10.00 - 23.00',
                'rating' => 4.7,
                'image_url' => 'https://picsum.photos/seed/steak/800/400',
            ],
            [
                'name' => 'Cafe Aroma',
                'type' => 'cafe',
                'address' => 'Jl. Anggrek No. 20, Tegal',
                'open_hours' => '08.00 - 21.00',
                'rating' => 4.4,
                'image_url' => 'https://picsum.photos/seed/aroma/800/400',
            ],
            [
                'name' => 'Restoran Sari Laut',
                'type' => 'restaurant',
                'address' => 'Jl. Anggrek No. 12, Tegal',
                'open_hours' => '10.00 - 22.00',
                'rating' => 4.7,
                'image_url' => 'https://picsum.photos/seed/sari/800/400',
            ],
            [
                'name' => 'Cafe Pelangi',
                'type' => 'cafe',
                'address' => 'Jl. Melati No. 25, Tegal',
                'open_hours' => '07.00 - 20.00',
                'rating' => 4.6,
                'image_url' => 'https://picsum.photos/seed/pelangi/800/400',
            ],
            [
                'name' => 'Resto Bumbu Rasa',
                'type' => 'restaurant',
                'address' => 'Jl. Dahlia No. 20, Tegal',
                'open_hours' => '11.00 - 22.00',
                'rating' => 4.5,
                'image_url' => 'https://picsum.photos/seed/bumbu/800/400',
            ],
            [
                'name' => 'Cafe Malam Senja',
                'type' => 'cafe',
                'address' => 'Jl. Kenanga No. 20, Tegal',
                'open_hours' => '15.00 - 00.00',
                'rating' => 4.3,
                'image_url' => 'https://picsum.photos/seed/malamsenja/800/400',
            ],
        ]);
    }
}
