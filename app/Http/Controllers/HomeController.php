<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Category;



class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();       // Get all sliders from DB
        $categories = Category::all();  // Get all categories from DB
        return view('home', compact('sliders', 'categories'));
    }
}
