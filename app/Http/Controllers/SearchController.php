<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductService; // (Assuming you have a service)

class SearchController extends Controller
{
    public function search(Request $request)
    {
        // Get search parameters
        $keyword = $request->input('keyword');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $sort = $request->input('sort', 'asc'); // Default: ascending

        // Fetch products (from API, database, etc.)
        $products = ProductService::searchProducts($keyword, $minPrice, $maxPrice, $sort);

        // Filter out N/A and null prices
        $filteredProducts = collect($products)->filter(function ($product) {
            return $product['price'] !== 'N/A' && $product['price'] !== null;
        })->values()->all();

        // Return view with filtered data
        return view('search.results', [
            'products' => $filteredProducts,
            'keyword' => $keyword,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'sort' => $sort,
        ]);
    }
}