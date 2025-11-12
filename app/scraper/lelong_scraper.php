<?php
function scrape_lelong($keyword) {
    $url = "https://www.lelong.com.my/catalog/all/list?TheKeyword=" . urlencode($keyword);
    $html = file_get_contents($url);

    $dom = new DOMDocument();
    @$dom->loadHTML($html);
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
}
