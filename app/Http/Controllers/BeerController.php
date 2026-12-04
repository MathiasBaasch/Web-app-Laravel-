<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beer;
use Illuminate\Support\Facades\Storage;

class BeerController extends Controller
{
    //
    public function index()
    {
        $beers = Beer::all();

        return view('beers.Index', ['beers' => $beers]);
    }

    public function show(Beer $beer)
    {
        return view('beers.Show', ['beerId' => $beer->id]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'average_rating' => 'nullable|numeric|min:0|max:5',
            'alc_percent' => 'required|numeric|min:0|max:100',
            'country' => 'required|string|max:255',
            'type' => 'required|in:Pilsner,Lager,IPA,Stout,Ale,Other',
            'pitching_type' => 'required|in:Bottomfermented,Topfermented,Spontaneouslyfermented',
            'image' => 'nullable|image',
        ]);

        //laver den nye øl
        $beer = new Beer();

        $beer->name = $request->name;
        $beer->average_rating = $request->average_rating;
        $beer->alc_percent = $request->alc_percent;
        $beer->country = $request->country;
        $beer->type = $request->type;
        $beer->pitching_type = $request->pitching_type;

        if ($request->hasFile('image'))
        {
            $beer->image_path = $request->file('image')->store('beers', 'public');
        }

        $beer->save();

        return redirect()->route('beer.index');
    }

    public function destroy($id)
    {
        $beer = Beer::findOrFail($id);

        $beer->delete();

        return redirect()->route('beer.index');
    }

    public function create()
    {
        return view('beers.Create');
    }

    public function mybeers()
    {
        $beers = Beer::all();

        return view('beers.MyBeers', compact('beers'));
    }

    public function edit(Beer $beer)
    {
        return view('beers.Edit', ['beer' => $beer, 'beerId' => $beer->id]);
    }

    public function update(Request $request, Beer $beer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'average_rating' => 'nullable|numeric|min:0|max:5',
            'alc_percent' => 'required|numeric|min:0|max:100',
            'country' => 'required|string|max:255',
            'type' => 'required|in:Pilsner,Lager,IPA,Stout,Ale,Other',
            'pitching_type' => 'required|in:Bottomfermented,Topfermented,Spontaneouslyfermented',
        ]);

        $beer->update($request->all());
        return redirect()->route('beer.index')->with('success', 'Beer updated successfully');
    }

    public function loginPage()
    {
        return view('beers.Login');
    }

    public function list()
    {
        $beers = Beer::all();
        return view('beers.List', compact('beers'));
    }

    public function indexJson()
    {
        return Beer::all();
    }

    public function storeJson(Request $request)
    {
         $request->validate([
            'name' => 'required|string|max:255',
            'average_rating' => 'nullable|numeric|min:0|max:5',
            'alc_percent' => 'required|numeric|min:0|max:100',
            'country' => 'required|string|max:255',
            'type' => 'required|in:Pilsner,Lager,IPA,Stout,Ale,Other',
            'pitching_type' => 'required|in:Bottomfermented,Topfermented,Spontaneouslyfermented',
            'image' => 'nullable|image',
        ]);

        //laver den nye øl
        $beer = new Beer();

        $beer->name = $request->name;
        $beer->average_rating = $request->average_rating;
        $beer->alc_percent = $request->alc_percent;
        $beer->country = $request->country;
        $beer->type = $request->type;
        $beer->pitching_type = $request->pitching_type;

        if ($request->hasFile('image'))
        {
            $beer->image_path = $request->file('image')->store('beers', 'public');
        }

        $beer->save();

        return response()->json([
            'message' => 'Successfully created beer!',
            'beer' => $beer
        ], 201);
    }

    public function showJson(Beer $beer)
    {
        return response()->json($beer);
    }

    public function editJson(Beer $beer)
    {
        return view('beers.Edit', ['beerId' => $beer->id]);
    }

    public function updateJson(Request $request, Beer $beer)
    {
        $validated = $request->validate([
           'name' => 'required|string|max:255',
           'average_rating' => 'nullable|numeric|min:0|max:5',
           'alc_percent' => 'required|numeric|min:0|max:100',
           'country' => 'required|string|max:255',
            'type' => 'required|in:Pilsner,Lager,IPA,Stout,Ale,Other',
            'pitching_type' => 'required|in:Bottomfermented,Topfermented,Spontaneouslyfermented',
        ]);

        $beer->update($validated);

        return response()->json([
            'message' => 'Beer updated successfully',
            'beer' => $beer
        ]);
    }

    public function deleteJson(Beer $beer)
    {
        $beer->delete();

        return response()->json([
            'message' => 'Beer deleted successfully'
        ]);
    }

}
