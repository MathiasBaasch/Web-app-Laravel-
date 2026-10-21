<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeerController extends Controller
{
    //
    public function index()
    {
        return view('Index');
    }

    public function create()
    {
        return view('Create');
    }

    public function mybeers()
    {
        return view('MyBeers');
    }

    public function login()
    {
        return view('Login');
    }
}
