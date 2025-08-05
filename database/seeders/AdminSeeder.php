<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Hapus data lama jika ada
        DB::table('nimadkp')->truncate();

        // Data admin default
        $admins = [
            [
                'username' => 'admin',
                'email' => 'admin@kedaipaparipi.com',
                'password' => Hash::make('123nimadkp123'),
            ]
        ];

        // Insert data admin
        foreach ($admins as $admin) {
            DB::table('nimadkp')->insert($admin);
        }

        echo "Admin accounts created successfully!\n";
        echo "===========================================\n";
        echo "Login credentials:\n";
        echo "1. Username: admin | Email: admin@kedaipaparipi.com | Password: 123nimadkp123\n";
        echo "===========================================\n";
    }
#   Update password terminal
#   php artisan tinker --execute="DB::table('nimadkp')->where('username', 'admin')->update(['password' => Hash::make('maudigantipasswordnya')]);"
}