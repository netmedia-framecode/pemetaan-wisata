<?php

namespace App\Http\Controllers;

use App\Models\TourismSpot;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $spots = TourismSpot::latest()->get();
        return view('home', compact('spots'));
    }

    public function peta()
    {
        $spots = TourismSpot::latest()->get();
        return view('peta', compact('spots'));
    }
}
