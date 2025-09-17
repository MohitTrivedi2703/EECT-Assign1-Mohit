<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the application's landing page.
     */
    public function index()
    {
        $featuredProducts = Product::find([1, 2, 3]);
        return view('home', compact('featuredProducts'));
    }
}