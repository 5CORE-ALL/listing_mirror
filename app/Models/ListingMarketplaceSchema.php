<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListingMarketplaceSchema extends Model
{
    use HasFactory;

    protected $fillable = ['schema_name','description','version','type','marketplace','status'];

     public function mpname()
    {
        return $this->hasOne(ListingMarketplace::class,'id','marketplace');
    }

//    public function items()
// {
//     return $this->belongsToMany(
//         ListingMarketplaceSchemaItem::class,
//         'listing_marketplace_schema_items', // actual pivot table name
//         'schema_id',                        // foreign key on pivot table pointing to this model
//         'field_id'                          // foreign key on pivot table pointing to related model
//     );
// }

public function items()
{
    return $this->belongsToMany(
        ListingMarketplaceSchemaItem::class,
        'listing_marketplace_schema_items', // ✅ renamed pivot table
        'schema_id',
        'field_id'
    )->withPivot('status'); // if you need extra pivot data
}

public function linked()
{
    return $this->hasMany(ListingMarketplaceSchemaItem::class,'schema_id','id');
}


}
