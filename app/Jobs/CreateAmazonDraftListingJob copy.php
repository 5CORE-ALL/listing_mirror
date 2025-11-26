<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\Product;
use App\Services\Amazon\AmazonListingService;

class CreateAmazonDraftListingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $productId;
    protected $channel;

    public function __construct($productId, $channel)
    {
        $this->productId = $productId;
        $this->channel = $channel;
    }


    public function handle()
    {
        $product = Product::findOrFail($this->productId);

        $schemaHelper = new AmazonSchemaHelper();
        $service = new AmazonListingService($channel, $schemaHelper);

      $service = app(AmazonListingService::class, [
    'channel' => $channel,
    'schemaHelper' => app(AmazonSchemaHelper::class)
]);

        $service->createDraftListing($product);

        \Log::channel('amazon')->info("Draft listing dispatched", [
            'sku' => $product->sku,
            'channel' => $this->channel,
        ]);
    }

}
