<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketplaceListingStatus extends Model
{
    use HasFactory;
        protected $fillable=['product_id','marketplace','sku','status','submissionId','issues','payload_data'];
}
