<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // $featuredProducts = Product::where('is_featured', true)
        //                         ->orderBy('price_value', 'asc')
        //                         ->limit(6)
        //                         ->get();
        
        // return view('home', compact('featuredProducts'));
        return view('home');
    }
}
