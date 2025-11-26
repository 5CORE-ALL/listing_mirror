<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListingMarketplaceFieldmaster extends Model
{
    use HasFactory;

    protected $fillable = ['field_name','type','validation','status'];

    //  public function product()
    // {
    //     return $this->belongsTo(Product::class);
    // }


}
