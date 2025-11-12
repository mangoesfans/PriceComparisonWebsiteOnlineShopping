<?php
function scrape_allit($keyword) {
    $url = "https://www.allithypermarket.com.my/search?type=product&q=" . urlencode($keyword);
    $html = file_get_contents($url);

    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    $xpath = new DOMXPath($dom);

    $products = [];

    $nodes = $xpath->query("//div[contains(@class,'t4s-product')]");

    foreach ($nodes as $node) {
        $nameNode = $xpath->query(".//h3[contains(@class,'t4s-product-title')]/a", $node);
        $priceNode = $xpath->query(".//div[contains(@class,'t4s-product-price')]", $node);

        if ($nameNode->length > 0 && $priceNode->length > 0) {
            $name = trim($nameNode->item(0)->nodeValue);
            $link = "https://www.allithypermarket.com.my" . $nameNode->item(0)->getAttribute('href');
            $price = trim($priceNode->item(0)->nodeValue);

            $products[] = [
                'name' => $name,
                'link' => $link,
                'price' => $price,
                'source' => 'All IT Hypermarket'
            ];
        }
    }

    return $products;
}
