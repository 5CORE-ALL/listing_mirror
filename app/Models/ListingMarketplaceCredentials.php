<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListingMarketplaceCredentials extends Model
{
    use HasFactory;

    protected $fillable = ['marketplace_id','accountid','lmc_key','lmc_secret','status'];

     public function marketplace_name()
    {
        return $this->hasOne(ListingMarketplace::class,'id','marketplace_id');
    }

}
