<?php
function scrape_youbeli($keyword) {
    $url = "https://www.youbeli.com/advanced_search_result.php?keywords=" . urlencode($keyword);
    $html = file_get_contents($url);

    $dom = new DOMDocument();
    @$dom->loadHTML($html);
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
                $link = "https://www.youbeli.com" . $link;
            }
            $price = trim($priceNode->item(0)->nodeValue);

            $products[] = [
                'name' => $name,
                'link' => $link,
                'price' => $price,
                'source' => 'Youbeli'
            ];
        }
    }

    return $products;
}

