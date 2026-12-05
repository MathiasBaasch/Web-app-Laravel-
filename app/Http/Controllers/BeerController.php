<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Beer;
use App\Models\Review;


class BeerController extends Controller
{
    //
    public function index()
    {
        $beers = Beer::withAvg('reviews', 'rating')
            ->has('reviews')
            ->get();

        return view('beers.Index', ['beers' => $beers]);
    }

    public function show(Beer $beer)
    {
        return view('beers.Show', ['beerId' => $beer->id]);
    }

    public function store(Request $request)
    {
       $this->createBeerReview($request);

       return redirect()->route('beer.index')->with('success', 'Review created successfully!');
    }

    public function destroy(Beer $beer)
    {
        $review = $beer->reviews()
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $review->delete();

        return redirect()->route('beer.mybeers')
            ->with('success', 'Review deleted successfully!');
    }

    public function create()
    {
        $beers = Beer::all();

        return view('beers.Create', compact('beers'));
    }

    public function mybeers()
    {
        $reviews = auth()->user()->reviews()->with('beer')->get();

        return view('beers.MyBeers', compact('reviews'));
    }

    public function edit(Beer $beer)
    {
        $review = $beer->reviews()
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('beers.Edit', [
            'beer' => $beer,
            'beerId' => $beer->id,
            'review' => $review,
        ]);
    }

    public function update(Request $request, Beer $beer)
    {
        $validated = $request->validate([
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
        ]);

        $review = $beer->reviews()
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $review->update([
            'rating' => $validated['rating'],
        ]);

        return redirect()->route('beer.mybeers')
            ->with('success', 'Review updated successfully!');
    }

    public function loginPage()
    {
        return view('beers.Login');
    }

    public function list()
    {
        $beers = Beer::withAvg('reviews', 'rating')
            ->has('reviews')
            ->get();

        return view('beers.partials.list', compact('beers'));
    }

    public function indexJson()
    {
        return Beer::withAvg('reviews', 'rating')
            ->has('reviews')
            ->get();
    }

    public function storeJson(Request $request)
    {
        $review = $this->createBeerReview($request);

        return response()->json([
            'message' => 'Review created successfully!',
            'review' => $review->load('beer')
        ], 201);
    }

    public function showJson(Beer $beer)
    {
        $beer->loadAvg('reviews', 'rating');
        $beer->load('reviews.user');

        return response()->json($beer);
    }

    public function editJson(Beer $beer)
    {
        $review = $beer->reviews()
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('beers.Edit', [
            'beer' => $beer,
            'beerId' => $beer->id,
            'review' => $review,
        ]);
    }

    public function updateJson(Request $request, Beer $beer)
    {
        $validated = $request->validate([
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
        ]);

        $review = $beer->reviews()
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $review->update([
            'rating' => $validated['rating'],
        ]);

        return response()->json([
            'message' => 'Review updated successfully',
            'review' => $review
        ]);
    }

    public function deleteJson(Beer $beer)
    {
        $review = $beer->reviews()
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $review->delete();

        return response()->json([
            'message' => 'Review deleted successfully!',
        ]);
    }



    //ny metode
    private function createBeerReview(Request $request): Review
    {
        $isNewBeer = $request->input('beer_id') === 'new';

        $rules = [
            'beer_id' => 'required',
            'rating' => 'required|numeric|min:1|max:5',
        ];

        if ($isNewBeer){
            $rules = array_merge($rules, [
                'name' => 'required|string|max:255',
                'alc_percent' => 'required|numeric|min:0|max:100',
                'country' => 'required|string|max:255',
                'type' => 'required|in:Pilsner,Lager,IPA,Stout,Ale,Other',
                'pitching_type' => 'required|in:Bottomfermented,Topfermented,Spontaneouslyfermented',
                'image' => 'nullable|image',
            ]);
        }
        else {
            $rules['beer_id'] = [
                'required',
                'integer',
                'exists:beers,id',
                Rule::unique('reviews', 'beer_id')->where('user_id', auth()->id()),
            ];
        }

        $validated = $request->validate($rules);

        return DB::transaction(function () use ($request, $validated, $isNewBeer) {
            if ($isNewBeer) {
                $beer = Beer::create([
                    'name' => $validated['name'],
                    'alc_percent' => $validated['alc_percent'],
                    'country' => $validated['country'],
                    'type' => $validated['type'],
                    'pitching_type' => $validated['pitching_type'],
                ]);

                if ($request->hasFile('image')) {
                    $beer->image_path = $request->file('image')->store('beers', 'public');

                    $beer->save();
                }
            }
            else {
                $beer = Beer::findOrFail($validated['beer_id']);
            }

            return $beer->reviews()->create([
                'user_id' => auth()->id(),
                'rating' => $validated['rating'],
            ]);
        });
    }
}
