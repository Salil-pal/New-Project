<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        // You can send categories, products, etc. here
        return view('about');
    }
}
