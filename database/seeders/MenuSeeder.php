<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::create(2025, 6, 15, 6, 10, 22);

        $menu = [
            ['Paket 1', 'Pancake, buah potong, kopi/teh susu', 50000.00, 'sarapan'],
            ['Paket 2', 'Toast (Roti panggang), bubur manado, kopi/teh susu', 50000.00, 'sarapan'],
            ['Paket 3', 'Toast (Roti panggang), telur 1/2 matang, kentang, ...', 50000.00, 'sarapan'],
            ['Paket 4', 'Scramble eggs (telur orak-arik), buah potong, kopi...', 50000.00, 'sarapan'],
            ['Lontong Kari', 'Lontong kari lezat', 35000.00, 'sarapan'],
            ['Bubur Ayam', 'Bubur ayam hangat', 25000.00, 'sarapan'],
            ['Nasi Campur Banda', 'Nasi campur khas Banda', 35000.00, 'makanan'],
            ['Nasi Rendang Paparipi', 'Nasi dengan rendang spesial', 40000.00, 'makanan'],
            ['Nasi Timbel Ayam', 'Nasi timbel ayam lezat', 35000.00, 'makanan'],
            ['Nasi Ikan Rica', 'Nasi dengan ikan rica pedas', 35000.00, 'makanan'],
            ['Nasi Goreng Paparipi', 'Nasi goreng spesial Paparipi', 35000.00, 'makanan'],
            ['Mie Goreng Paparipi', 'Mie goreng spesial Paparipi', 35000.00, 'makanan'],
            ['Pisang Goreng', 'Pisang goreng hangat', 25000.00, 'makanan'],
            ['Singkong Goreng', 'Singkong goreng crispy', 25000.00, 'makanan'],
            ['Pisang Aroma', 'Cemilan pisang aroma manis', 20000.00, 'makanan'],
            ['Pisang Bakar', 'Pisang bakar coklat keju', 25000.00, 'makanan'],
            ['Roti Bakar', 'Roti bakar berbagai rasa', 20000.00, 'makanan'],
            ['Cilok Aci Bandung', 'Cilok aci bumbu kacang', 25000.00, 'makanan'],
            ['Tahu Crispy', 'Tahu goreng crispy', 20000.00, 'makanan'],
            ['Jamur Crispy', 'Jamur goreng crispy', 20000.00, 'makanan'],
            ['Otak-otak Bakar', 'Otak-otak ikan bakar', 25000.00, 'makanan'],
            ['Pisang Nugget', 'Pisang nugget coklat keju', 25000.00, 'makanan'],
            ['Pisang Goreng Wijen', 'Pisang goreng tabur wijen', 25000.00, 'makanan'],
            ['Hot/Iced Kopi Hitam Arabika/Robusta', 'Kopi hitam panas/dingin', 20000.00, 'minuman'],
            ['Hot/Iced Kopi Susu', 'Kopi susu panas/dingin', 20000.00, 'minuman'],
            ['Hot/Iced Affogato', 'Kopi espresso dengan es krim', 25000.00, 'minuman'],
            ['Hot/Iced Americano', 'Kopi Americano panas/dingin', 20000.00, 'minuman'],
            ['Hot/Iced Masala Chai Latte', 'Teh rempah susu panas/dingin', 25000.00, 'minuman'],
            ['Hot/Iced Red Velvet Latte', 'Latte rasa red velvet', 25000.00, 'minuman'],
            ['Hot/Iced Chocolate', 'Coklat panas/dingin', 25000.00, 'minuman'],
            ['Hot/Iced Matcha Latte', 'Latte matcha Jepang', 25000.00, 'minuman'],
            ['Hot/Iced Taro Latte', 'Latte taro ungu', 25000.00, 'minuman'],
            ['Hot/Iced Thai Tea', 'Teh Thailand panas/dingin', 20000.00, 'minuman'],
            ['Hot/Iced Susu Gula Aren', 'Susu dengan gula aren', 25000.00, 'minuman'],
            ['Hot/Iced Teh Tarik', 'Teh tarik panas/dingin', 20000.00, 'minuman'],
            ['Hot/Iced Lemon Tea', 'Teh lemon panas/dingin', 20000.00, 'minuman'],
            ['Hot/Iced Lychee Tea', 'Teh leci panas/dingin', 20000.00, 'minuman'],
            ['Hot/Iced Teh Tawar', 'Teh tawar panas/dingin', 15000.00, 'minuman'],
            ['Iced Milo', 'Milo dingin', 20000.00, 'minuman'],
            ['Iced Susu', 'Susu dingin', 20000.00, 'minuman'],
            ['Iced Tea', 'Teh dingin', 15000.00, 'minuman'],
        ];

        $insertData = [];

        foreach ($menu as $index => $menu) {
            $insertData[] = [
                'id' => $index + 1,
                'nama' => $menu[0],
                'deskripsi' => $menu[1],
                'harga' => $menu[2],
                'kategori' => $menu[3],
                'image' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('menu')->insert($insertData);
    }
}
