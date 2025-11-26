<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketplaceSchema extends Model
{
    use HasFactory;

     protected $fillable = ['marketplace','schema','last_updated','status'];
}
