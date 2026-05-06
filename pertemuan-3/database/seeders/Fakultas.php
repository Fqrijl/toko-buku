<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Fakultas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('fakultas')->insert([
            [
                'id' => 1,
                'nama_fakultas' => 'Fakultas Sains dan Teknologi',
                'created_at' => date('Y-m-d H:i:s'),
                
            ],
            [
                'id' => 2,
                'nama_fakultas' => 'Fakultas Peternakan',
                'created_at' => date('Y-m-d H:i:s'),
                
            ],
        ]);
    }
}
