<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Prodi extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tabel_prodi')->insert([
            [
                'id' => 1,
                'nama_prodi' => 'Teknik Informatika',
                'fakultas_id' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                
            ],
            [
                'id' => 2,
                'nama_prodi' => 'Sistem Informasi',
                'fakultas_id' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                
            ],
            [
                'id' => 3,
                'nama_prodi' => 'Peternakan',
                'fakultas_id' => 2,
                'created_at' => date('Y-m-d H:i:s'),
                
            ],
        ]);

    }
}
