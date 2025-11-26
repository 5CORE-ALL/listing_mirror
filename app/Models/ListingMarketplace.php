<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListingMarketplace extends Model
{
    use HasFactory;

    protected $fillable = ['channel_name','marketplace','conntection_status','price_sync','use_sale_price','currency_conversion','price_rules','status'];

    //  public function product()
    // {
    //     return $this->belongsTo(Product::class);
    // }

}
