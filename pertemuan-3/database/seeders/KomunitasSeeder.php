<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KomunitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('komunitas')->insert([
            // 'id' => 1,
            'nama' => 'Komunitas A',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        DB::table('komunitas')->insert([
            // 'id' => 2,
            'nama' => 'Komunitas B',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
