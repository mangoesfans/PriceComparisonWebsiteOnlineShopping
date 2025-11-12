<?php

namespace App\Services;

use GuzzleHttp\Client;
use Symfony\Component\DomCrawler\Crawler;
use DOMDocument;
use DOMXPath;

class ScraperService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.5',
                'Connection' => 'keep-alive',
            ],
            'timeout' => 60,
            'connect_timeout' => 30,
            'verify' => false,
            'allow_redirects' => true,
        ]);
    }

    public function scrapeAll(string $keyword): array
    {
        $results = [];
        
        $sites = [
            'Allit' => 'scrapeAllit',
            'Gloo' => 'scrapeGloo',
            'Lelong' => 'scrapeLelong',
            'Tmt' => 'scrapeTmt',
            'Youbeli' => 'scrapeYoubeli'
        ];
        
        foreach ($sites as $name => $method) {
            try {
                $siteResults = $this->$method($keyword);
                $results = array_merge($results, $siteResults);
                error_log("$name: " . count($siteResults) . " products found");
            } catch (\Exception $e) {
                error_log("$name scraper failed: " . $e->getMessage());
            }
        }
        
        return $results;
    }

    public function scrapeAllit(string $keyword): array
    {
        try {
            $url = "https://www.allithypermarket.com.my/search?type=product&q=" . urlencode($keyword);
            $html = $this->fetchHtmlWithRetry($url);
            
            if (empty($html)) {
                error_log("Allit scraper: Empty HTML content");
                return [];
            }

            $crawler = new Crawler($html);
            $products = [];

            $crawler->filter('div.t4s-product')->each(function (Crawler $node) use (&$products) {
                $name = $node->filter('h3.t4s-product-title a')->text('');
                $link = $node->filter('h3.t4s-product-title a')->attr('href');
                $price = $node->filter('div.t4s-product-price')->text('');
                
                if (!empty($name) && !empty($link)) {
                    $products[] = [
                        'name' => trim($name),
                        'link' => "https://www.allithypermarket.com.my" . $link,
                        'price' => trim($price),
                        'source' => 'All IT Hypermarket'
                    ];
                }
            });

            return $products;
        } catch (\Exception $e) {
            error_log("Allit scraper error: " . $e->getMessage());
            return [];
        }
    }

    public function scrapeGloo(string $keyword): array
    {
        try {
            $url = "https://www.gloo.com.my/index.php?category_id=0&search=" . urlencode($keyword) . "&submit_search=&route=product%2Fsearch";
            $html = $this->fetchHtmlWithRetry($url);
            
            if (empty($html)) {
                error_log("Gloo scraper: Empty HTML content");
                return [];
            }

            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $loaded = @$dom->loadHTML($html);
            
            if (!$loaded) {
                error_log("Gloo scraper: Failed to load HTML into DOMDocument");
                return [];
            }
            
            $xpath = new DOMXPath($dom);
            $products = [];
            $nodes = $xpath->query("//div[contains(@class,'product-item-container')]");

            foreach ($nodes as $node) {
                $nameNode = $xpath->query(".//div[contains(@class,'hide-cont')]//h4/a", $node);
                $priceNode = $xpath->query(".//span[contains(@class,'price-new')]", $node);

                if ($nameNode->length > 0 && $priceNode->length > 0) {
                    $name = trim($nameNode->item(0)->nodeValue);
                    $link = $nameNode->item(0)->getAttribute('href');
                    $price = trim($priceNode->item(0)->nodeValue);

                    $products[] = [
                        'name' => $name,
                        'link' => $link,
                        'price' => $price,
                        'source' => 'Gloo'
                    ];
                }
            }

            return $products;
        } catch (\Exception $e) {
            error_log("Gloo scraper error: " . $e->getMessage());
            return [];
        }
    }

    public function scrapeLelong(string $keyword): array
    {
        try {
            $url = "https://www.lelong.com.my/catalog/all/list?TheKeyword=" . urlencode($keyword);
            $html = $this->fetchHtmlWithRetry($url);
            
            if (empty($html)) {
                error_log("Lelong scraper: Empty HTML content");
                return [];
            }

            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $loaded = @$dom->loadHTML($html);
            
            if (!$loaded) {
                error_log("Lelong scraper: Failed to load HTML into DOMDocument");
                return [];
            }
            
            $xpath = new DOMXPath($dom);
            $products = [];
            $nodes = $xpath->query("//div[contains(@class,'item')]");

            foreach ($nodes as $node) {
                $nameNode = $xpath->query(".//b[@data-name]", $node);
                $priceNode = $xpath->query(".//b[@data-price]", $node);

                if ($nameNode->length > 0 && $priceNode->length > 0) {
                    $name = $nameNode->item(0)->getAttribute('data-name');
                    $price = "RM" . $priceNode->item(0)->getAttribute('data-price');
                    $link = "https://www.lelong.com.my" . $nameNode->item(0)->getAttribute('data-link');

                    $products[] = [
                        'name' => $name,
                        'link' => $link,
                        'price' => $price,
                        'source' => 'Lelong'
                    ];
                }
            }

            return $products;
        } catch (\Exception $e) {
            error_log("Lelong scraper error: " . $e->getMessage());
            return [];
        }
    }

    public function scrapeTmt(string $keyword): array
    {
        try {
            $url = "https://www.tmt.my/products-search?search=" . urlencode($keyword);
            $html = $this->fetchHtmlWithRetry($url);
            
            if (empty($html)) {
                error_log("Tmt scraper: Empty HTML content");
                return [];
            }

            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $loaded = @$dom->loadHTML($html);
            
            if (!$loaded) {
                error_log("Tmt scraper: Failed to load HTML into DOMDocument");
                return [];
            }
            
            $xpath = new DOMXPath($dom);
            $products = [];
            $nodes = $xpath->query("//div[contains(@class,'border-box') and contains(@class,'product-list-card')]");

            foreach ($nodes as $node) {
                $nameNode = $xpath->query(".//p[contains(@class,'product-title')]/a", $node);
                $priceNode = $xpath->query(".//p[contains(@class,'product-price')]//span[@itemprop='lowPrice']", $node);

                if ($nameNode->length > 0 && $priceNode->length > 0) {
                    $name = trim($nameNode->item(0)->nodeValue);
                    $link = $nameNode->item(0)->getAttribute('href');
                    if (strpos($link, 'http') !== 0) {
                        $link = "https://www.tmt.my" . $link;
                    }
                    $price = trim($priceNode->item(0)->nodeValue);

                    $products[] = [
                        'name' => $name,
                        'link' => $link,
                        'price' => $price,
                        'source' => 'TMT.my'
                    ];
                }
            }

            return $products;
        } catch (\Exception $e) {
            error_log("Tmt scraper error: " . $e->getMessage());
            return [];
        }
    }

    public function scrapeYoubeli(string $keyword): array
    {
        try {
            $url = "https://www.youbeli.com/advanced_search_result.php?keywords=" . urlencode($keyword);
            $html = $this->fetchHtmlWithRetry($url);
            
            if (empty($html)) {
                error_log("Youbeli scraper: Empty HTML content");
                return [];
            }

            // 保存HTML用于调试
            // file_put_contents('youbeli_debug.html', $html);

            $dom = new DOMDocument();
            libxml_use_internal_errors(true);
            $loaded = @$dom->loadHTML($html);
            
            if (!$loaded) {
                error_log("Youbeli scraper: Failed to load HTML into DOMDocument");
                return [];
            }
            
            $xpath = new DOMXPath($dom);
            $products = [];
            
            // Youbeli 可能的新选择器
            $productSelectors = [
                "//div[contains(@class, 'product-layout')]",
                "//div[contains(@class, 'product-item')]",
                "//div[contains(@class, 'product-thumb')]",
                "//div[@class='product-list']/div",
                "//div[contains(@class, 'product-block')]",
                "//div[contains(@class, 'item') and contains(@class, 'product')]",
                "//div[@class='product-grid']/div",
                "//div[contains(@class, 'caption')]",
            ];
            
            $nodes = null;
            foreach ($productSelectors as $selector) {
                $nodes = $xpath->query($selector);
                if ($nodes && $nodes->length > 0) {
                    error_log("Youbeli found products with selector: " . $selector);
                    break;
                }
            }
            
            if (!$nodes || $nodes->length === 0) {
                // 尝试更通用的选择器
                $nodes = $xpath->query("//div[contains(@class, 'product')]");
                if ($nodes->length === 0) {
                    error_log("Youbeli scraper: No products found with any selector");
                    return [];
                }
            }

            foreach ($nodes as $node) {
                // 产品名称选择器
                $nameSelectors = [
                    ".//div[contains(@class, 'name')]//a",
                    ".//h4//a", 
                    ".//a[contains(@class, 'product-name')]",
                    ".//a[@class='title']",
                    ".//div[@class='name']/a",
                    ".//h4/a",
                    ".//a[contains(@href, 'product_id')]",
                ];
                
                $nameNode = null;
                foreach ($nameSelectors as $selector) {
                    $result = $xpath->query($selector, $node);
                    if ($result->length > 0) {
                        $nameNode = $result->item(0);
                        break;
                    }
                }
                
                if (!$nameNode) {
                    continue;
                }
                
                // 价格选择器
                $priceSelectors = [
                    ".//span[contains(@class, 'price')]",
                    ".//p[contains(@class, 'price')]",
                    ".//div[contains(@class, 'price')]",
                    ".//span[@class='price-new']",
                    ".//span[contains(@class, 'special-price')]",
                    ".//div[@class='price']",
                    ".//span[@class='price']",
                    ".//p[@class='price']",
                ];
                
                $priceNode = null;
                foreach ($priceSelectors as $selector) {
                    $result = $xpath->query($selector, $node);
                    if ($result->length > 0) {
                        $priceNode = $result->item(0);
                        break;
                    }
                }

                if ($nameNode) {
                    $name = trim($nameNode->nodeValue);
                    $link = $nameNode->getAttribute('href');
                    
                    if ($link && strpos($link, 'http') !== 0) {
                        $link = "https://www.youbeli.com/" . ltrim($link, '/');
                    }
                    
                    $price = $priceNode ? trim($priceNode->nodeValue) : 'Price not found';
                    
                    $products[] = [
                        'name' => $name,
                        'link' => $link,
                        'price' => $price,
                        'source' => 'Youbeli'
                    ];
                }
            }

            return $products;
        } catch (\Exception $e) {
            error_log("Youbeli scraper error: " . $e->getMessage());
            return [];
        }
    }

    protected function fetchHtml(string $url): string
    {
        try {
            $response = $this->client->get($url);
            $html = (string) $response->getBody();
            
            if (empty($html)) {
                error_log("Empty response from URL: " . $url);
                return '';
            }
            
            return $html;
        } catch (\Exception $e) {
            error_log("Failed to fetch URL: " . $url . " - Error: " . $e->getMessage());
            return '';
        }
    }

    protected function fetchHtmlWithRetry(string $url, int $maxRetries = 3): string
    {
        $retryCount = 0;
        
        while ($retryCount < $maxRetries) {
            try {
                $html = $this->fetchHtml($url);
                
                if (!empty($html)) {
                    return $html;
                }
                
                $retryCount++;
                sleep(1);
                
            } catch (\Exception $e) {
                $retryCount++;
                sleep(1);
            }
        }
        
        error_log("Failed to fetch URL after $maxRetries attempts: " . $url);
        return '';
    }
}