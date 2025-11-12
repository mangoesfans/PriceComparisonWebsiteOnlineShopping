<?php

namespace App\Http\Controllers;

use App\Services\ScraperService;

class PriceController extends Controller
{
    public function compare()
    {
        $scraper = new ScraperService();
        
        // Get filtered and sorted products
        $products = $scraper->scrapeAll('laptop');
        
        // Save to file (optional)
        $filePath = storage_path('app/public/results.txt');
        $scraper->saveResultsToFile($products, $filePath);
        
        return view('products.compare', ['products' => $products]);
    }

    
}