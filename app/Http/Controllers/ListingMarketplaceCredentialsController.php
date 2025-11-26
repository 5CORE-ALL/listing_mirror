<?php

namespace App\Http\Controllers;

use App\Models\ListingMarketplace;
use App\Models\ListingMarketplaceCredentials;
use CoreComponentRepository;
use Illuminate\Http\Request;

class ListingMarketplaceCredentialsController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $col_name = null;
        $query = null;
        $sort_search = null;
        $marketplace_credentials = ListingMarketplaceCredentials::where('status', 1);

        if ($request->search != null) {
            $sort_search = $request->search;
            $marketplace_credentials = $marketplace_credentials
                ->where('name', 'like', '%' . $sort_search . '%');

        }
        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $marketplace_credentials->with('marketplace_name')->orderBy($col_name, $query);
            // $sort_type = $request->type;
        }

        $marketplace_credentials = $marketplace_credentials->orderBy('created_at', 'desc')->paginate(15);

        return view('backend.listings.marketplace_credentials.index', compact('marketplace_credentials', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        CoreComponentRepository::initializeCache();
        $marketplaces = ListingMarketplace::where('status', 1)->get();
        return view('backend.listings.marketplace_credentials.create',compact('marketplaces'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $marketplace_credentials = new ListingMarketplaceCredentials();
        $marketplace_credentials->fill($request->toArray());
        $marketplace_credentials->save();
        flash(translate('MarketPlace Credentials has been created successfully'))->success();
           return redirect()->route('marketplace.credentials.index');
    }

    /**
     * Display the specified resource.
     */
    public function view($id)
    {
        $marketplace_credentials = ListingMarketplaceCredentials::findOrFail($id);
        $marketplaces = ListingMarketplace::where('status', 1)->get();
        return view('backend.listings.marketplace_credentials.view', compact('marketplace_credentials','marketplaces'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $marketplace_credentials = ListingMarketplaceCredentials::findOrFail($id);
        $marketplaces = ListingMarketplace::where('status', 1)->get();
        return view('backend.listings.marketplace_credentials.edit', compact('marketplace_credentials','marketplaces'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $marketplace_credentials = ListingMarketplaceCredentials::findOrFail($request->credential_id);
        $filteredData = collect($request->all())->except(['id'=='credential_id'])->toArray();
        $marketplace_credentials->fill($filteredData);
        $marketplace_credentials->save();
        flash(translate('MarketPlace Credentials has been updated successfully'))->success();
        return redirect()->route('marketplace.credentials.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $marketplace_credentials = ListingMarketplaceCredentials::findOrFail($id);
        $marketplace_credentials->delete();
        flash(translate('MarketPlace Credentials deleted successfully'))->error();
        return back();
    }
}
