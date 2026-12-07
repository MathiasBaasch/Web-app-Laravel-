<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\User;
use App\Models\Beer;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $beers = Beer::all();
        $users = User::all();

        foreach ($beers as $beerIndex => $beer) {
            foreach ($users as $userIndex => $user) {

                Review::create([
                    'beer_id' => $beer->id,
                    'user_id' => $user->id,
                    'rating' => (($beerIndex + $userIndex) % 5) + 1,
                ]);
            }
        }
    }
}
