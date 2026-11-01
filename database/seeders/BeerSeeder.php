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
            'image_path' => 'beers/groen-tuborg.jpg',
        ]);

        Beer::create([
            'name' => 'Carlsberg Nordic',
            'average_rating' => 1,
            'alc_percent' => 0,
            'country' => 'Denmark',
            'type' => 'Pilsner',
            'pitching_type' => 'Bottomfermented',
            'image_path' => 'beers/carlsberg-nordic-pilsner.jpg',
        ]);

        Beer::create([
            'name' => 'Guinness',
            'average_rating' => 3,
            'alc_percent' => 4.2,
            'country' => 'Ireland',
            'type' => 'Stout',
            'pitching_type' => 'Topfermented',
            'image_path' => 'beers/guinness.jpg',
        ]);

        Beer::create([
           'name' => 'Thisted Bryghus Christmas Ale',
           'average_rating' => 2,
           'alc_percent' => 5.5,
           'country' => 'Denmark',
           'type' => 'Ale',
           'pitching_type' => 'Topfermented',
           'image_path' => 'beers/jule-oel.jpg',
        ]);
    }
}
