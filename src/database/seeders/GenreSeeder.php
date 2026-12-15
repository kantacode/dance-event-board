<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $genres = ['HIPHOP', 'JAZZ', 'LOCK', 'POP', 'HOUSE', 'BREAKING', 'WAACK', 'K-POP', 'その他'];

        foreach ($genres as $name) {
            \App\Models\Genre::firstOrCreate(['name' => $name]);
        }
    }
}
