<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::all();

        try {
            $reviewsResponse = Http::get('http://localhost:8081/api/reviews');
            $reviews = $reviewsResponse->json()['data'] ?? [];
        } catch (\Exception $e) {
            $reviews = [];
        }

        return view('home', compact('products', 'reviews'));
    }
}