<?php
function scrape_gloo($keyword) {
    $url = "https://www.gloo.com.my/index.php?category_id=0&search=" . urlencode($keyword) . "&submit_search=&route=product%2Fsearch";
    $html = file_get_contents($url);

    $dom = new DOMDocument();
    @$dom->loadHTML($html);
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
}
