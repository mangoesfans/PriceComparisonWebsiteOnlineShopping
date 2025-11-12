<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckPriceChanges extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prices:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $products = Product::all();
        $tracker = new PriceTrackerService();
            
        foreach ($products as $product) {
            $tracker->trackPriceChanges($product);
        }
            
        $this->info('Price changes checked successfully.');
    }
}
