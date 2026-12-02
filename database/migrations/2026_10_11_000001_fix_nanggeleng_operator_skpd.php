<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $nanggeleng = DB::table('skpds')
            ->where('nama_skpd', 'Kelurahan Nanggeleng')
            ->first();

        if (!$nanggeleng) {
            return;
        }

        // Repair production accounts created with the parent district relation.
        DB::table('users')
            ->where(function ($query) {
                $query->where('name', 'like', '%NANGGELENG%')
                    ->orWhere('username', 'like', '%NANGGELENG%')
                    ->orWhere('email', 'like', '%nanggeleng%');
            })
            ->update(['id_skpd' => $nanggeleng->id]);
    }

    public function down(): void
    {
        $parent = DB::table('skpds')
            ->where('nama_skpd', 'Kecamatan Citamiang')
            ->first();

        if (!$parent) {
            return;
        }

        DB::table('users')
            ->where(function ($query) {
                $query->where('name', 'like', '%NANGGELENG%')
                    ->orWhere('username', 'like', '%NANGGELENG%')
                    ->orWhere('email', 'like', '%nanggeleng%');
            })
            ->update(['id_skpd' => $parent->id]);
    }
};