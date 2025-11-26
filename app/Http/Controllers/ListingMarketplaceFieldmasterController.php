<?php

namespace App\Http\Controllers;

use App\Models\ListingMarketplaceFieldmaster;
use CoreComponentRepository;
use Illuminate\Http\Request;

class ListingMarketplaceFieldmasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $col_name = null;
        $query = null;
        $sort_search = null;
        $field_master = ListingMarketplaceFieldmaster::where('status', 1);
        if ($request->search != null) {
            $sort_search = $request->search;
            $field_master = $field_master
                ->where('name', 'like', '%' . $sort_search . '%');

        }
        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $field_master->orderBy($col_name, $query);
            // $sort_type = $request->type;
        }

        $field_master = $field_master->orderBy('created_at', 'desc')->paginate(15);

        return view('backend.listings.marketplace_field_master.index', compact('field_master', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        CoreComponentRepository::initializeCache();
        return view('backend.listings.marketplace_field_master.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $field_master = new ListingMarketplaceFieldmaster();
        $field_master->fill($request->toArray());
        $field_master->save();
        flash(translate('New Field has been created successfully'))->success();
           return redirect()->route('marketplace.fieldsmaster.index');
    }

    /**
     * Display the specified resource.
     */
    public function view($id)
    {
        $field_master = ListingMarketplaceFieldmaster::findOrFail($id);
        return view('backend.listings.marketplace_field_master.view', compact('field_master'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $field_master = ListingMarketplaceFieldmaster::findOrFail($id);
        return view('backend.listings.marketplace_field_master.edit', compact('field_master'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $field_master = ListingMarketplaceFieldmaster::findOrFail($request->field_id);
        $filteredData = collect($request->all())->except(['id'])->toArray();
        $field_master->fill($filteredData);
        $field_master->save();
        flash(translate('Field has been updated successfully'))->success();
        return redirect()->route('marketplace.fieldsmaster.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $field_master = ListingMarketplaceFieldmaster::findOrFail($id);
        $field_master->delete();
        flash(translate('Field deleted successfully'))->error();
        return back();
    }
}
