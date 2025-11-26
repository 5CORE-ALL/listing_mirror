<?php

namespace App\Models;

use App;
use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;

class Product extends Model
{
    use PreventDemoModeChanges;
 
    protected $fillable = ['title','sku','upc','description','photos','tags','unit_price ','purchase_price'];
    
    public function channelListing()
    {
        return $this->hasMany(MarketplaceListingStatus::class, 'product_id', 'id');
    }

    public function acceptedChannelListing()
{
    return $this->hasMany(MarketplaceListingStatus::class, 'product_id', 'id')
                ->where('status', 'Accepted');
}
    
}
