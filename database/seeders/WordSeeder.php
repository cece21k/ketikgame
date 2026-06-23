<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/WordSeeder.php
public function run()
    {
        $words = ['apel', 'pisang', 'meja', 'komputer', 'internet', 'laravel'];
        foreach ($words as $word) {
            \App\Models\Word::create(['word' => $word]);
        }
    }
}
