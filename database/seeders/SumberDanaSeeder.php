<?php

namespace Database\Seeders; // <-- WAJIB TAMBAHKAN BARIS INI

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SumberDanaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama_sumber_dana' => 'DAU SG', 'created_at' => now(), 'updated_at' => now()],
            ['nama_sumber_dana' => 'DBHCHT', 'created_at' => now(), 'updated_at' => now()],
            ['nama_sumber_dana' => 'DAK NON FISIK', 'created_at' => now(), 'updated_at' => now()],
            ['nama_sumber_dana' => 'DAK FISIK', 'created_at' => now(), 'updated_at' => now()],
            ['nama_sumber_dana' => 'PAJAK ROKOK', 'created_at' => now(), 'updated_at' => now()],
            ['nama_sumber_dana' => 'DID Insentif Fiskal', 'created_at' => now(), 'updated_at' => now()],
            ['nama_sumber_dana' => 'BANKEU', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('sumber_dana')->insert($data);
    }
}