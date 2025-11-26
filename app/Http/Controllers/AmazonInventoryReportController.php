<?php

namespace App\Http\Controllers;

use Log;
use Auth;

use Response;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use CoreComponentRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use JsonSchema\Constraints\Factory;
use Illuminate\Support\Facades\Http;
use JsonSchema\Constraints\Constraint;
use App\Services\Amazon\AmazonReportService;
use App\Models\AmazonInventoryReporting;

/*** Controller for managing Amazon listing products.
 ** Handles product type lookup, schema retrieval, draft submission,
 ** and communication with Amazon's Selling Partner API for product listings.
 ***/

class AmazonInventoryReportController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $refreshToken;
    private $accessKeyId;
    private $marketplaceId;
    private $sellerId;    

    public function __construct()
    {        
        $this->clientId = env('SPAPI_LWA_CLIENT_ID');
        $this->clientSecret = env('SPAPI_LWA_CLIENT_SECRET');
        $this->refreshToken = env('SPAPI_LWA_REFRESH_TOKEN');
        $this->marketplaceId = env('SPAPI_LWA_MARKETPLACE_ID');        
        $this->sellerId = env('SPAPI_LWA_SELLER_ID');
    }

    public function index(){
        $reports=AmazonInventoryReporting::all();
         return view('backend.product.products.reporting.amazon.index',compact('reports'));
    }

    public function generateReport()
    {
        $reportId = (new AmazonReportService())->startReporting();
        AmazonInventoryReporting::updateOrCreate(
            ['reportId' => $reportId],
            ['status' => 'in_queue']
        );
        return response()->json([
            'status' => 'success',
            'data' => $reportId
        ]);
    }


    public function getReportAll()
    {        
        $reports=AmazonInventoryReporting::all();
        return response()->json([
            'status' => 'success',
            'data' => $reports
        ]);
    }

    public function checkReportStatus(Request $request){
        $reportId=$request->reportid;
        $status = (new AmazonReportService())->checkReportStatus($reportId);
        AmazonInventoryReporting::where('reportid',$reportId)->update(['status' => $status['processingStatus']]);
        return response()->json([
            'status' => 'success',
            'data' => $status
        ]);
    }

    
    public function fetchReportStatus(Request $request){
        $reportId=$request->reportid;
        $report = (new AmazonReportService())->getReport($reportId);
        dd($report);
        return response()->json([
            'status' => 'success',
            'data' => $status
        ]);
    }


}
