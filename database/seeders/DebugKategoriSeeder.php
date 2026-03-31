<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DebugKategoriSeeder extends Seeder
{
    public function run(): void
    {
        $cols = DB::select("SHOW COLUMNS FROM bukus");
        foreach ($cols as $col) {
            echo $col->Field . "\n";
        }
    }
}
