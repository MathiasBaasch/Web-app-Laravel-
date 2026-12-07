<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;
use App\Models\Beer;

class BeerSeeder extends Seeder
{
    public function run(): void
    {
        Beer::create([
            'name' => 'Grøn Tuborg',
            'alc_percent' => 4.6,
            'country' => 'Denmark',
            'type' => 'Pilsner',
            'pitching_type' => 'Bottomfermented',
            'image_path' => 'beers/groen-tuborg.jpg',
        ]);

        Beer::create([
            'name' => 'Carlsberg Nordic',
            'alc_percent' => 0,
            'country' => 'Denmark',
            'type' => 'Pilsner',
            'pitching_type' => 'Bottomfermented',
            'image_path' => 'beers/carlsberg-nordic-pilsner.jpg',
        ]);

        Beer::create([
            'name' => 'Guinness',
            'alc_percent' => 4.2,
            'country' => 'Ireland',
            'type' => 'Stout',
            'pitching_type' => 'Topfermented',
            'image_path' => 'beers/guinness.jpg',
        ]);

        Beer::create([
           'name' => 'Thisted Bryghus Christmas Ale',
           'alc_percent' => 5.5,
           'country' => 'Denmark',
           'type' => 'Ale',
           'pitching_type' => 'Topfermented',
           'image_path' => 'beers/jule-oel.jpg',
        ]);

        Beer::create([
            'name' => 'Skovlyst julebryg mørk gylden ale',
            'alc_percent' => 5.5,
            'country' => 'Denmark',
            'type' => 'Ale',
            'pitching_type' => 'Topfermented',
            'image_path' => 'beers/Skovlyst-julebryg.jpg',
        ]);

        Beer::create([
            'name' => 'Budweiser',
            'alc_percent' => 5.0,
            'country' => 'USA',
            'type' => 'Lager',
            'pitching_type' => 'Bottomfermented',
            'image_path' => 'beers/budweiser.jpg',
        ]);

        Beer::create([
            'name' => 'Jacobsen Yakima IPA',
            'alc_percent' => 6.5,
            'country' => 'Danmark',
            'type' => 'IPA',
            'pitching_type' => 'Topfermented',
            'image_path' => 'beers/yakima.jpg',
        ]);

        $images = [
            'groen-tuborg.jpg',
            'carlsberg-nordic-pilsner.jpg',
            'guinness.jpg',
            'jule-oel.jpg',
            'Skovlyst-julebryg.jpg',
            'budweiser.jpg',
            'yakima.jpg',
        ];

        foreach ($images as $image) {
            $source = database_path('seeders/images/' . $image);

            if (file_exists($source)) {
                Storage::disk('public')->put(
                    'beers/' . $image,
                    file_get_contents($source)
                );
            }
        }
    }
}
