<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'menu_id' => 1,
                'username' => 'Rifal',
                'email' => 'rifal@mail.com',
                'nilai' => 5.0,
                'komentar' => 'Menu enak banget!',
                'created_at' => Carbon::now(),
            ],
            [
                'menu_id' => 2,
                'username' => 'Gilang',
                'email' => 'gilang@mail.com',
                'nilai' => 4.0,
                'komentar' => 'Lumayan mantap.',
                'created_at' => Carbon::now(),
            ],
            [
                'menu_id' => 1,
                'username' => 'Putri',
                'email' => 'putri@mail.com',
                'nilai' => 3.5,
                'komentar' => 'Kurang pedas sedikit.',
                'created_at' => Carbon::now(),
            ],
            [
                'menu_id' => 3,
                'username' => 'Andi',
                'email' => 'andi@mail.com',
                'nilai' => 2.0,
                'komentar' => 'Kurang sesuai selera.',
                'created_at' => Carbon::now(),
            ],
            [
                'menu_id' => 4,
                'username' => 'Sinta',
                'email' => 'sinta@mail.com',
                'nilai' => 5.0,
                'komentar' => 'Best menu!',
                'created_at' => Carbon::now(),
            ],
            [
                'menu_id' => 2,
                'username' => 'Budi',
                'email' => 'budi@mail.com',
                'nilai' => 1.0,
                'komentar' => 'Kurang recommended.',
                'created_at' => Carbon::now(),
            ],
        ];

        DB::table('rating')->insert($data);
    }
}
