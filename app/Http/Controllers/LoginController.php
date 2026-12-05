<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    //
    public function create()
    {
        return view('beers.Login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth()->attempt($credentials)) {
            return redirect()->route('beer.index')->with('success', 'You have been logged in!');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.'
        ]);
    }

    public function destroy()
    {
        auth()->logout();
        return redirect()->route('beer.index')->with('success', 'You have been logged out!');
    }
}
