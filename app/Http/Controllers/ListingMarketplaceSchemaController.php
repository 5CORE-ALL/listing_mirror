<?php

namespace App\Http\Controllers;

use App\Models\ListingMarketplace;
use App\Models\ListingMarketplaceFieldmaster;
use App\Models\ListingMarketplaceSchema;
use App\Models\ListingMarketplaceSchemaItem;
use CoreComponentRepository;
use Illuminate\Http\Request;

class ListingMarketplaceSchemaController extends Controller
{
   /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $col_name = null;
        $query = null;
        $sort_search = null;
        $schemas = ListingMarketplaceSchema::where('status', 1);
        if ($request->search != null) {
            $sort_search = $request->search;
            $schemas = $schemas
                ->where('name', 'like', '%' . $sort_search . '%');

        }
        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $schemas = $schemas->orderBy($col_name, $query);
            // $sort_type = $request->type;
        }

        $schemas = $schemas->orderBy('created_at', 'desc')->paginate(15);
        return view('backend.listings.marketplace_schema.index', compact('schemas', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        CoreComponentRepository::initializeCache();
        $marketplaces = ListingMarketplace::where('status', 1)->get();
        $fields=ListingMarketplaceFieldmaster::where('status', 1)->get();
        return view('backend.listings.marketplace_schema.create', compact('marketplaces','fields'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $schema = new ListingMarketplaceSchema();
        $schemaData = $request->except('fields');
        $itemIds = $request->input('fields', []);
        $schema->fill($schemaData);
        $schema->save();
        if (!empty($itemIds)) {$schema->items()->attach($itemIds);}
        flash(translate('New Schema has been created successfully'))->success();
           return redirect()->route('marketplace.mappings.index');
    }

    /**
     * Display the specified resource.
     */
    public function view($id)
    {
        $schema = ListingMarketplaceSchema::findOrFail($id);
        $marketplaces = ListingMarketplace::where('status', 1)->get();
        $fields=ListingMarketplaceFieldmaster::where('status', 1)->get();
        return view('backend.listings.marketplace_schema.view', compact('schema','fields','marketplaces'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $schema = ListingMarketplaceSchema::findOrFail($id);
        $marketplaces = ListingMarketplace::where('status', 1)->get();
        $fields=ListingMarketplaceFieldmaster::where('status', 1)->get();
        return view('backend.listings.marketplace_schema.edit', compact('schema','fields','marketplaces'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $schema = ListingMarketplaceSchema::findOrFail($request->schema_id);
        $schemaData = $request->except('fields');
        $itemIds = $request->input('fields', []);
        $schema->fill($schemaData);
        $schema->save();

        if (!empty($itemIds)) {$schema->items()->sync($itemIds);}
        flash(translate('Schema has been updated successfully'))->success();
        return redirect()->route('marketplace.mappings.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $field_master = ListingMarketplaceSchema::findOrFail($id);
        $field_master->delete();
        flash(translate('Schema deleted successfully'))->error();
        return back();
    }


     public function getschemabyMarketplaceId(Request $request)
    {
        $schema = ListingMarketplaceSchema::where('marketplace',$request->marketplace_id)->get()->map(function ($item) {
        return [
            'value' => $item->schema_name, // or whatever field you want as the display value
            'id'    => $item->id,
        ];
    });

    return response()->json([
    'status' => true,
    'data'   => $schema,
]);

    }


    public function getItemsbyschemaId(Request $request)
    {
        $fields = ListingMarketplaceSchemaItem::where('schema_id', $request->schema_id)
    ->get()
    ->map(function ($item) {
        $fieldMaster = ListingMarketplaceFieldmaster::find($item->field_id);
        return [
            'id'         => $item->id,
            'name'       => $fieldMaster?->field_name ?? $item->field_name,
            'type'       => $fieldMaster?->field_type ?? $item->field_type,
            'validation' => $fieldMaster?->validation ?? $item->validation,
        ];
    });


    return response()->json([
    'status' => true,
    'data'   => $fields,
]);

    }
}
