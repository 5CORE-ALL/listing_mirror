<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Product;
use App\Services\Amazon\AmazonListingService;
use App\Helpers\AmazonSchemaHelper;

class CreateAmazonDraftListingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $productId;
    protected $channel;

    /**
     * Create a new job instance.
     */
    public function __construct($productId, $channel)
    {
        $this->productId = $productId;
        $this->channel = $channel;
    }

    /**
     * Execute the job.
     */
    public function handle(AmazonSchemaHelper $schemaHelper)
    {
        $product = Product::findOrFail($this->productId);

        // Use dependency injection for AmazonSchemaHelper and create service
        $service = new AmazonListingService($this->channel, $schemaHelper);

        $service->createDraftListing($product);

        \Log::channel('amazon')->info("Draft listing dispatched", [
            'sku' => $product->sku,
            'channel' => $this->channel,
        ]);
    }
}
