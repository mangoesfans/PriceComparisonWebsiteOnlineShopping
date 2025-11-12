<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ScraperService;
use Illuminate\Support\Collection;

class ProductController extends Controller
{
    protected $scraperService;

    public function __construct(ScraperService $scraperService)
    {
        $this->scraperService = $scraperService;
    }

    public function index()
    {
        return view('index');
    }

    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|max:255',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'sort' => 'in:asc,desc,popular'
        ]);

        $keyword = $request->input('keyword');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $sort = $request->input('sort', 'asc');

        $products = $this->scraperService->scrapeAll($keyword);

        $processedProducts = collect($products)->map(function ($product) {
            return [
                'source' => $product['source'],
                'name' => $product['name'],
                'price' => $product['price'],
                'price_value' => $this->extractPriceValue($product['price']),
                'link' => $product['link'],
                'valid' => $this->isValidPrice($product['price'])
            ];
        });

        $validProducts = $processedProducts->filter(function ($product) use ($minPrice, $maxPrice) {
            if (!$product['valid']) return false;
            if ($minPrice && $product['price_value'] < $minPrice) return false;
            if ($maxPrice && $product['price_value'] > $maxPrice) return false;
            return true;
        });

        $platformStats = $validProducts->groupBy('source')->map(function ($platformProducts) {
            return [
                'count' => $platformProducts->count(),
                'average_price' => $this->formatPrice($platformProducts->avg('price_value')),
                'products' => $platformProducts->values()
            ];
        })->sortByDesc('count');

        $sortedProducts = $this->sortProducts($validProducts, $sort);

        return view('search.results', [
            'products' => $sortedProducts,
            'keyword' => $keyword,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'sort' => $sort,
            'platformStats' => $platformStats,
            'totalResults' => $validProducts->count()
        ]);
    }

    public function platformProducts(Request $request, $platform)
    {
        $keyword = $request->input('keyword', session('search_keyword'));
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $sort = $request->input('sort', 'asc');

        session(['search_keyword' => $keyword]);

        $products = $this->scraperService->scrapeAll($keyword);

        $platformProducts = collect($products)
            ->where('source', $platform)
            ->map(function ($product) {
                return [
                    'source' => $product['source'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'price_value' => $this->extractPriceValue($product['price']),
                    'link' => $product['link'],
                    'valid' => $this->isValidPrice($product['price'])
                ];
            })
            ->filter(function ($product) use ($minPrice, $maxPrice) {
                if (!$product['valid']) return false;
                if ($minPrice && $product['price_value'] < $minPrice) return false;
                if ($maxPrice && $product['price_value'] > $maxPrice) return false;
                return true;
            });

        $sortedProducts = $this->sortProducts($platformProducts, $sort);

        return view('search.platform', [
            'platform' => $platform,
            'products' => $sortedProducts,
            'keyword' => $keyword,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'sort' => $sort
        ]);
    }

    protected function extractPriceValue($priceStr)
    {
        if (is_numeric($priceStr)) return (float)$priceStr;
        if (empty($priceStr) || strtoupper($priceStr) === 'N/A') return 0;
        $clean = preg_replace('/[^0-9.]/', '', $priceStr);
        return (float)$clean;
    }

    protected function formatPrice($price)
    {
        return $price > 0 ? 'RM ' . number_format($price, 2) : 'N/A';
    }

    protected function isValidPrice($priceStr)
    {
        $price = strtoupper(trim($priceStr));
        return !empty($price) && $price !== 'N/A' && $this->extractPriceValue($priceStr) > 0;
    }

    protected function sortProducts($products, $sort)
    {
        switch ($sort) {
            case 'desc':
                return $products->sortByDesc('price_value')->values();
            case 'popular':
                return $products->sortByDesc(function ($product) {
                    return $product['price_value'];
                })->values();
            default:
                return $products->sortBy('price_value')->values();
        }
    }
}