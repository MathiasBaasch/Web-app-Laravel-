<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Beer;

class BeerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Beer::create([
            'name' => 'Grøn Tuborg',
            'average_rating' => 4,
            'alc_percent' => 4.6,
            'country' => 'Denmark',
            'type' => 'Pilsner',
            'pitching_type' => 'Bottomfermented',
        ]);

        Beer::create([
            'name' => 'Carlsberg Nordic',
            'average_rating' => 1,
            'alc_percent' => 0,
            'country' => 'Denmark',
            'type' => 'Pilsner',
            'pitching_type' => 'Bottomfermented',
        ]);

        Beer::create([
            'name' => 'Guinness',
            'average_rating' => 3,
            'alc_percent' => 4.2,
            'country' => 'Ireland',
            'type' => 'Stout',
            'pitching_type' => 'Topfermented',
        ]);
    }
}
