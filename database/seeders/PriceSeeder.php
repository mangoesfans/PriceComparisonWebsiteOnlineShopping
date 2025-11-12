<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Price;
use App\Models\Product;
use App\Models\Platform;

class PriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $product = Product::where('name', 'iPhone 16 Pro')->first();
        $shopee = Platform::where('name', 'Shopee Malaysia')->first();
        $lazada = Platform::where('name', 'Lazada Malaysia')->first();

        if (!$product || !$shopee || !$lazada) {
            throw new \Exception('Missing product or platform data!');
        }

        Price::create([
            'product_id' => $product->id,
            'platform_id' => $shopee->id,
            'price' => 4214.00,
            'product_url' => 'https://shopee.com.my/Apple-iPhone-16-Pro-i.1459563281.26426532105?sp_atk=4e4e8192-f9b8-452f-9aa2-dc752bd1977d&xptdk=4e4e8192-f9b8-452f-9aa2-dc752bd1977d',
        ]);

        Price::create([
            'product_id' => $product->id,
            'platform_id' => $lazada->id,
            'price' => 4549.00,
            'product_url' => 'https://www.lazada.com.my/products/pdp-i4270379171-s24135746656.html?c=&channelLpJumpArgs=&clickTrackInfo=query%253Aiphone%252B16%252Bpro%253Bnid%253A4270379171%253Bsrc%253ALazadaMainSrp%253Brn%253A23c84f684e92183bd045a66d666bfdce%253Bregion%253Amy%253Bsku%253A4270379171_MY%253Bprice%253A4549%253Bclient%253Adesktop%253Bsupplier_id%253A300152556234%253Bbiz_source%253Ah5_hp%253Bslot%253A0%253Butlog_bucket_id%253A470687%253Basc_category_id%253A3%253Bitem_id%253A4270379171%253Bsku_id%253A24135746656%253Bshop_id%253A1768821%253BtemplateInfo%253A107880_D_E%2523-1_A3_C%25231103_L%2523&freeshipping=1&fs_ab=2&fuse_fs=&lang=en&location=Wp%20Kuala%20Lumpur&price=4549&priceCompare=skuId%3A24135746656%3Bsource%3Alazada-search-voucher%3Bsn%3A23c84f684e92183bd045a66d666bfdce%3BoriginPrice%3A454900%3BdisplayPrice%3A454900%3BsinglePromotionId%3A900000046876202%3BsingleToolCode%3ApromPrice%3BvoucherPricePlugin%3A0%3Btimestamp%3A1753593426200&ratingscore=4.981060606060606&request_id=23c84f684e92183bd045a66d666bfdce&review=264&sale=921&search=1&source=search&spm=a2o4k.searchlist.list.0&stock=1',
        ]);
    }
}
