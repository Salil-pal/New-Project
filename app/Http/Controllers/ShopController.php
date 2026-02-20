<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        // You can send categories, products, etc. here
        return view('shop');
    }
}
