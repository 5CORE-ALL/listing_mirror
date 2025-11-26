<?php

namespace App\Http\Controllers;

use App\Models\ListingMarketplace;
use CoreComponentRepository;
use Illuminate\Http\Request;
use Twilio\Rest\Preview\Marketplace;

class ListingMarketplaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $col_name = null;
        $query = null;
        $sort_search = null;
        $marketplaces = ListingMarketplace::where('status', 1);

        if ($request->search != null) {
            $sort_search = $request->search;
            $marketplaces = $marketplaces
                ->where('name', 'like', '%' . $sort_search . '%');

        }
        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $marketplaces->orderBy($col_name, $query);
            // $sort_type = $request->type;
        }

        $marketplaces = $marketplaces->orderBy('created_at', 'desc')->paginate(15);

        return view('backend.listings.marketplace.index', compact('marketplaces', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        CoreComponentRepository::initializeCache();
        return view('backend.listings.marketplace.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $channel = new ListingMarketplace();
        $channel->channel_name=$request->channel_name;
        $channel->marketplace=$request->marketplace;
        $channel->conntection_status=$request->conntection_status;
        $channel->price_sync=$request->price_sync;
        $channel->use_sale_price=$request->use_sale_price;
        $channel->currency_conversion=$request->currency_conversion;
        $channel->price_rules=json_encode([
            'price_adjustment'=> $request->price_adjustment,
            'product_price_adjustby'=>$request->product_price_adjustby,
            'adjust_price_bypercent_fixed'=>$request->adjust_price_bypercent_fixed,
            'price_rounding'=>$request->price_rounding]
        );
        $channel->status=$request->status;
        $channel->save();
        flash(translate('Channel has been created successfully'))->success();
           return redirect()->route('marketplace.index');
    }

    /**
     * Display the specified resource.
     */
    public function view($id)
    {
        $marketplace = ListingMarketplace::findOrFail($id);
        return view('backend.listings.marketplace.view', compact('marketplace'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $marketplace = ListingMarketplace::findOrFail($id);
        return view('backend.listings.marketplace.edit', compact('marketplace'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $channel = ListingMarketplace::findOrFail($request->marketplace_id);
        $channel->channel_name=$request->channel_name;
        $channel->marketplace=$request->marketplace;
        // $channel->connection_status=$request->connection_status;
        $channel->price_sync=$request->price_sync;
        $channel->use_sale_price=$request->use_sale_price;
        $channel->currency_conversion=$request->currency_conversion;
        $channel->price_rules=json_encode([
            'price_adjustment'=> $request->price_adjustment,
            'product_price_adjustby'=>$request->product_price_adjustby,
            'adjust_price_bypercent_fixed'=>$request->adjust_price_bypercent_fixed,
            'price_rounding'=>$request->price_rounding]
        );
        $channel->status=$request->status;
        $channel->save();
        flash(translate('MarketPlace has been updated successfully'))->success();
        return redirect()->route('marketplace.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $marketplace = ListingMarketplace::findOrFail($id);
        $marketplace->delete();
        flash(translate('MarketPlace deleted successfully'))->error();
        return back();
    }

    public function getallproducttypes(){

    }
}
