<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;

class AmazonInventoryReporting extends Model
{
    protected $fillable = ['reportid', 'status'];
}
