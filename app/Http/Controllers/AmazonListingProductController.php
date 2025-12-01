<?php

    namespace App\Http\Controllers;

    use Log;
    use Auth;
    use Image;
    use Storage;
    use Response;
    use Carbon\Carbon;
    use App\Models\Upload;
    use App\Models\Product;
    use Illuminate\Support\Arr;
    use Illuminate\Support\Str;
    use CoreComponentRepository;
    use Illuminate\Http\Request;
    use Illuminate\Http\JsonResponse;
    use JsonSchema\Constraints\Factory;
    use Illuminate\Support\Facades\Http;
    use JsonSchema\Constraints\Constraint;
    use App\Http\Resources\V2\UploadedFileCollection;

    use App\Models\MarketplaceListingStatus;
    use App\Services\Amazon\AmazonProductService;
    use App\Helpers\AmazonProductPayloadHelper;
    use App\Http\Controllers\AizUploadController;
    use Illuminate\Support\Facades\App;


    /*** Controller for managing Amazon listing products.
     ** Handles product type lookup, schema retrieval, draft submission,
    ** and communication with Amazon's Selling Partner API for product listings.
    ***/

    class AmazonListingProductController extends Controller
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


        public function findKeyword(Request $request)
        {
            $keyword = $request->input('keyword');
            $amazon = new AmazonProductService();
            $productTypesResponse = $amazon->getProductTypeByName($keyword);
            $options = [];
            foreach ($productTypesResponse['productTypes'] ?? [] as $type) {
                if (isset($type['name'], $type['displayName'])) { $options[] = ['value' => $type['name'],'label' => $type['displayName']]; }
            }
            return response()->json(['status' => 'success', 'options' => $options ]);
        }

        public function getSchemabyProductType(Request $request)
        {
            $productType = $request->input('productType');
            $itemName=$request->itemName;
            $productTypeText=$request->productTypeText;
            if (!$productType) { return response()->json(['status' => 'error', 'message' => 'Missing productType']); }
            $type=strtolower($productType);
            return view("backend.product.products.Amazon_Partials.".$type.'_full',['productType' => $productType,'itemName' => $itemName,'productTypeText'=>$productTypeText])->render();


            // $html = view("backend.product.products.Amazon_Partials.".$type, ['productType' => $productType,'itemName' => $itemName])->render();
            // return response($html);

            // return view("backend.product.products.Amazon_Partials.".$type)->render('productType','itemName');
            // $amazon = new AmazonProductService();
            // $schema = $amazon->getschemaByProductType($productType);
            // $schemaJson=json_decode($schema['schema_definition'],true);
            // $masterSchema=json_decode($schema['schema_master'],true);
            // $propertyGroups=$masterSchema['propertyGroups'];
            // $required = $schemaJson['required'] ?? [];
            // $schemaArray = is_string($schemaJson) ? json_decode($schemaJson, true) : $schemaJson;

            // if (!is_array($schemaArray) || !isset($schemaArray['type'])) {return response()->json(['status' => 'error', 'message' => 'Invalid schema structure']);}

            // // TEST
            // $requiredProperties = [];
            // $allProperties = $schemaJson['properties'] ?? [];
            // foreach ($required as $requiredField) {
            //     if (isset($allProperties[$requiredField])) {
            //         $requiredProperties[$requiredField] = $allProperties[$requiredField];
            //     }
            // }

            // $allpayload = $this->buildPayload($requiredProperties);
            // $issues = $amazon->ItemValidationPreview('11092025 NEW DEMO V4', $productType, $allpayload);
            // $attributes = collect($issues['issues'])->flatMap(fn($issue) => $issue['attributeNames'] ?? [])->unique()->values();
            // foreach ($attributes as $orequiredField) {
            //     if (isset($allProperties[$orequiredField])) {
            //         $requiredProperties[$orequiredField] = $allProperties[$orequiredField];
            //     }
            // }

            // $minrequirements=array_merge($required,$attributes->toArray());
            // $minrequirements=array_unique($minrequirements);

            // $propertyGroupsFiltered=[];

            // foreach ($propertyGroups as $groupKey => $group) {
            //     $filteredProperties = array_values(array_filter(
            //         $group['propertyNames'],
            //         fn($prop) => in_array($prop, $minrequirements, true)
            //     ));

            //     if (!empty($filteredProperties)) {
            //         $propertyGroupsFiltered[$groupKey] = [
            //             'title' => $group['title'],
            //             'description' => $group['description'],
            //             'propertyNames' => $filteredProperties,
            //         ];
            //     }
            // }

            // $newRequiredProperties=[];
            // foreach ($propertyGroupsFiltered as $groupKey => $group) {
            //     $groupProperties = [];
            //     foreach ($group['propertyNames'] as $propertyName) {
            //         if (isset($requiredProperties[$propertyName])) { $groupProperties[$propertyName] = $requiredProperties[$propertyName]; }
            //     }
            //     if (!empty($groupProperties)) { $newRequiredProperties[$groupKey] = $groupProperties; }
            // }

            // $a=$this->parseSchema($newRequiredProperties);
            // // dd();
            // // $formFields=$this->generateForm($newRequiredProperties);
            // return response()->json([
            //     // 'status'     => true,
            //     'amazonForm' => $a,
            //     'allpayload' => $allpayload,
            //     'schema'     => $schemaJson]);
        }


        public function submitDraft(Request $request){

            $marketplaceId = $this->marketplaceId;
            $amazon = new AmazonProductService();
            $requestPayload = $request->all();

            $productType = $requestPayload['productType'];
            $searchKeyword = $requestPayload['searchbykeyword'];
            $sku=$requestPayload['sku'];

            $input = Arr::except($request->all(), ['sku','productType','searchbykeyword','_token','button']);
            $images=[
                $input['main_product_image_locator'][0]["media_location"],
                $input['other_product_image_locator_1'][0]["media_location"],
                $input['other_product_image_locator_2'][0]["media_location"],
                $input['other_product_image_locator_3'][0]["media_location"],
                $input['other_product_image_locator_4'][0]["media_location"].
                $input['other_product_image_locator_5'][0]["media_location"],
                $input['other_product_image_locator_6'][0]["media_location"],
                $input['other_product_image_locator_7'][0]["media_location"],
                $input['other_product_image_locator_8'][0]["media_location"],
            ];

            if (env('FILESYSTEM_DRIVER') != 'local') {
                $imagesurl_controller = new AizUploadController();
                $imagesUrl=$imagesurl_controller->get_files_url($images);
                $urls=array_column($imagesUrl, 'file_name');
            }
            else{
                $urls=[
                    "https://uce376bce752decec4fd3cccd003.previews.dropboxusercontent.com/p/thumb/ACylsbf_BXngR__OAKBDSjWhub1x2nK0VjTu5ekcSYkViXXqfVLrqDqGbcnHeXbcDzelXpB3VXbtEIEutaCfDH1kstkUBFTYjJ8_7IvXJPxV0fSK0IlURkqy9ugtxrsIBV_69xbZuh-mVc5Xi9t-KR8gpgiFvtI3GsTntUws_DPFTcZ105s8o6RAc_gP4qiIi_-c_vyq9lmmSAunELZYJKem458J6_RfEMIg3axvP45AmQ0aPZg_bgAbWCDLj4BnuwdS3LXZVgS5MSo2HORV4J-LN9mfrq2IuN3siH4OLI5jTIHILtvxAn58-WoqQ_EaXACFS0pIvsGSlaxj_JygMhhpNBEa0s98Iby5hDMl8vSHgw/p.jpeg",
                    "https://uc6c5f0f1fbfb80975b1caca04b1.previews.dropboxusercontent.com/p/thumb/ACyBuKNhH6z8kDmUqCAMv0RsSIfVvJ5-Znyk3l0Oh4DD0ey6OmgkXGDhOgh6n9_yyUHTWc27shZWgBc8-NkKdRVLjfUtJFPhj8sNinR6xQtgUt_Uo47hs3N3UZCSYZVR8AdlVdVZh1THoJ5DNWBXUCXhA9Kv17LqVt82_stBlYHB4gzGjD5Ri0k7dXh22PvNXHjSnMh4kdW7Av2VOi1cr-oa3koEpfjbta34TwicBt8i4vjmc-6a8vaeRFc3E7-XXpcWd2vdQPZsSK0DJlms5TF_Cqlh67g9NVLMekoHpOhQ1g8H9c3m6k5k69Wvj6FEP1Cea2bv1ylupb62F-aTex-TIWRAyRwIdZjEVzO2AGoFBA/p.jpeg",
                    "https://ucbdf7dbfcba5dba65630df3a2a5.previews.dropboxusercontent.com/p/thumb/ACwY5OpCbYkQvOMHCK_kdYnSPzXifRkYNyoUbK3kDJjaOu2jzYuw-c22B0RzhZ3ImkWvkV5jFyKWgmWsJj10ZnDq47HOSQqVhT8DtozUTTfFV0K5J8GgcwMvHy4GobKParkd3_L7jmeDyH1mQBe-UtyUAMPAex8YC-vpJo2bIlha6FF8Ri8a7We5PB33ea5LiAPMp_w2RrMG3cNI90ow_RVDWcr9Zzm6VCSQnVLQ2WcbmW39dDXkqLyTxuuRhoul1TAH3Rc-m3ij0Am3kNLQCpJ2X-L_xV3a9Iiitbb1pyUTp4tiqw5C4iQMUtiYEFQi0KNkm7L58DTw23vPDwyrMiK25YJaCDrkZh22WYxy8xtSxA/p.jpeg",
                    "https://ucc2fbe67ce0930dbe08887a890b.previews.dropboxusercontent.com/p/thumb/ACx135OAa6pmuh8fUwau2mbHHQdM2Sg0d6x2HauKOfVafX591zcJjtX0Y8b51FuVcJ_3ppJWlTpHzVIuYPkhPN63V_YiME_50tD6hBThgcgyTRb-OIiGyXNj8MtcGMRgs1VBser_Le5EVqqlvjngI497Vtuo7Ud_UFW7JwIkixEIc2LEim1b9XNiUpKGfqDljvwDhXwU5KDOr_PDCCWN8KH4JMiJB0Sy9FvSFL1mY3s9qL14-v1PLAufanuXnyn7gauRg0Dr1PNRgtgACx_FzDUgjJkgxXvLTw1fq2-TTcvIZHKZnzDraKXLWAKdFwTl9dGfmy8OvBXzBnWLbxmxZnv1dgcHSg1bTw7hWNsSBu2ZFg/p.jpeg",
                    "https://uc13e75f3d79a6f2d3fd52316c91.previews.dropboxusercontent.com/p/thumb/ACxKC3XsxX_NUUia2r272wMa94lyu6TItg0mQIxUOlSFCvzouMmtQNK0i6wviCNE6CiB_51IT3_GUCjvQGM6nzFJI0zMDmHYCCD0E1KeyU0UTgFOFDafBrMrbLiv8XOkFlinwAWGO0mz38BZIPksMiG_XDnhsjIvZFoYn7Gj49iNyO7HD_1E2_n2ny_ClUcHxjHRdbbCEV9HBwObKBdPtKVwJtn9_PeWlk0v4wYn3p9v7d_zkwXjFqpbYgqUS7Du9mkT3OSzv8pD4zGddXPZyGy_thaKPm56d9_M-0o-7V1fl5KSqrwvL6mv521teyjB7i4yMstPguN9OsAM4e1o3w-HouF6xfK3q6rWaySh7ZCXEA/p.jpeg",
                    "https://ucfae592181f45569334ca263576.previews.dropboxusercontent.com/p/thumb/ACz0flwKK02tRV3SdhKp_n8WmKiS7u97JAsLElDo62YUlzSbaB3h09jeIIsaomyoPqEUtOuUA9h0Ko4w-tHW9ditY_zLp7qlJYjRlMH3BxvD484IK1JfBpFaxuGW9Boc8x72AoqwOR0cVJvUqqMKTL0EKbHYupfbnhDoJr8O9zGq79cZqPTiHr2lZmB5zp7K6JCOGSkDX7gv3qmCktF8cYrLtjS6JfTLgIG7T0f5Cc37TPzHwYmIilcqy-utkregH7rYB85u2n6IXpj-dz_qUdRdVVHFjXNYmXQW6YdnY5TNrHv1juHR-oVZsLSN1keAfWy-MiEURsEQIpCroRjjOr_ftq7leFDFe6yBG7ev4t6GgQ/p.jpeg",
                    "https://ucb7764344ffa302619a0f79f37c.previews.dropboxusercontent.com/p/thumb/ACyyLofw7Vj0swwowTkIkMveH2UgQNQhA3yrO6UnHIMA1yBth3_5hox9XicdB88N30EFMpIsqYOk9NVKcUp2N5twycWSfzXwV98RMVqb240rS1u7spmET4-jidVibePm_tZkad9S_QNjMZmX2veWkSTTpniwabgPL4JREwOoNKLaaCAxAK3lli79p8ubeBUwZdwKSS52utZZtm3DLDZGyByCdu7LQMq06IS-spdpyEgc3prRHIwotuXXT9cW_yLRgdwQpOaAhoGtt8wHRoUVk4YeUh-9dxEhkKn6igPtIli4hv4CBi5NosntNmqmoj0AhHmamIV2acZzApgZTluUsv3OzzLNwsPuo9XK0K6YlvAC7Q/p.jpeg",
                    "https://ucb846637b3c355a3432df7b8152.previews.dropboxusercontent.com/p/thumb/ACyXKIOM4n5-XGtMcvSb-G7O9LLUlrXqLtYtLwzUji1juMWRyVPaZmwZRD62cmDhqOOETTBSFy5JFm31n2222g-45ahHv50tX2L5jAp2IZYzZFh0_bvwOJRjGN5j2K9wYUmpcLp6UGEl8a3y6lMfgCuBUziVHuBuTWYBlVGBo6L1uVUffD0Bvi4HumvlwXQzH5u2E4QSJby2ZLfx-SFQDIbg_SEqZK2x1BFBq_S4OLsZU7DCyr1WibdB0Cg56yBHHwBjSX-KflULxWqgIBn4sN3XT7wf03xSy3JOxCqqGULMlmmcowYt07WJYQRo7eHdDTlDK0JgtEw_7VBCFl5f6NEA1SvyDl3qAs_aKeqYpGj_Pg/p.jpeg",
                    "https://uc542619256cf0e40077ede6e218.previews.dropboxusercontent.com/p/thumb/ACys4uGN9aVjfJ3N4XtkpprrvqUFBO-TBwVtnPcB9c-JW-b0b5pLLfnddvBFXnowN1BYCU27Mf4COH-ixhPdt8HK8CMeLRHvzhvlcUsBfBTtDOwS-J5HDAqydaH-dzWxWoGeW5k7RZjcVu8cqhOvuNSveb-LCol-MtwTViby2vkO4h4SUAkV7odyTA_6iH8edOsS3cFMVjBJOcEasLdvuyfK9KfMzCbz1o0BJYdF8VaYwsYrVd4gdtnaqjGEcdJ8pOu0kkyI5zeglKHyXY9MOdCve5njyCHaVEWYuhVAgmbW_VpNwyoUQOjcXWLQb9XMpug9K52noX9QZ7gpL5UwSl4DsKwCa2EW_3yK2qMYrZHsgA/p.jpeg",
                ];
            }
            // dd($urls);

            $sampleAttributes = AmazonProductPayloadHelper::getPayloadForType($productType, $marketplaceId);
            $result = $this->mergeIntoSampleAttributes($sampleAttributes, $input, $marketplaceId);


            $index = 0;
            array_walk_recursive($result, function (&$value, $key) use ($urls, &$index) {
                // if ($key === 'media_location') {
                if ($key === 'media_location' && isset($urls[$index])) {
                    $value = $urls[$index];
                    $index++;
                }
            });

            // dd(json_encode($result));
            return $this->amazonsubmitDraftProcess($result,$sku,$productType);

            // $finalPayload = [
            //     'productType'  => $productType,
            //     'attributes'   => $attributes,
            //     'requirements' => 'LISTING_PRODUCT_ONLY'
            // ];
            // return response()->json(['status' => 'ok', 'payload' => $finalPayload]);
        }


        public function submitDraftDirect(Request $request){
            $onlydraft=$request->onlydraft;
            $requestPayload = $request->all();
            $productType = $requestPayload['productType'];
            $searchKeyword = $requestPayload['searchbykeyword'];
            $sku=$requestPayload['sku'];
            $input = Arr::except($request->all(), ['sku','productType','searchbykeyword','_token','button','onlydraft']);
            $oi=explode(',',$input['other_product_image_locator'][0]);
            $images=[$input['main_product_image_locator'][0]["media_location"]];
            $images=array_merge($images,$oi);
                // $input['other_product_image_locator_1'][0]["media_location"],
                // $input['other_product_image_locator_2'][0]["media_location"],
                // $input['other_product_image_locator_3'][0]["media_location"],
                // $input['other_product_image_locator_4'][0]["media_location"],
                // $input['other_product_image_locator_5'][0]["media_location"],
                // $input['other_product_image_locator_6'][0]["media_location"],
                // $input['other_product_image_locator_7'][0]["media_location"],
                // $input['other_product_image_locator_8'][0]["media_location"],
            // ];

            // if (env('FILESYSTEM_DRIVER') != 'local' || (!App::environment('local'))) {
                $imagesurl_controller = new AizUploadController();
                $imagesUrl=$imagesurl_controller->get_files_url($images);
                $urls=array_column($imagesUrl, 'file_name');
            // }
            // else{
            //     $urls=$images;
                // $urls=[
                //     "https://ucb6c0720b713b58a4dbf32dd018.previews.dropboxusercontent.com/p/thumb/ACwvTxICx9QyZKP08UCqXRG3ykk-z03xu5zXA4tMJHh2d0piuGMfq9K41aouLkMC6adlNp94evodjOuIDHlO1UeTSgU17NsbUDGGqMAYTvcxeLQFElIorNBTMhthw1zemEgN6JT_hcicPWaKsygA97pQQYOjvEU8lqxl9G2l46yPxVgccYk2YPDLmrECsmNC6jsfkKxXt34FQ0Or4Ovjj7VFBarcsASOFWpZLgmRSPgTIkYUKL6s0Gjbgp7Tl_3ww1LNW_ufEmxB4Hr3DZVur9hs1-8S60Re_H8YKUEI0ewaDHfK9HadqSQHe1aK6qoFKTe5-PbIhIHHxkedOaaCUVj6pqWm51_LdBWVlSNB9T0mqQ/p.jpeg",
                //     "https://uc348081394bb6a1918ef74e6d18.previews.dropboxusercontent.com/p/thumb/ACzuiYLTNxYnwhOwrSgjytaZkZE6l0jCbB-BkTZUcg8RSH-9qVo-Qoxhs6E857lhlHQ2dUxNMJvdXR6pFgH-BZll8QDHl2Z5aTFWphKq9TlngmIMXT8bA77KyoSeNCV6jwWGGgPCsVVmoLcTSELy9XEtS4159HI0EYX5HSFRwtLBPzW2c6R-wXwdA_duLeNRn6VRehWLsGIRkjhhY9KGWpaylCbdx993weyPz9YCAufkjnDkjWz4ur2DZFbxXQl_jZiazsq0HAX6_-EYP9yDE0UXdUwV5m_PIZl0i6O6glknqeVzrVBk_IiVnZQwKlFLu3khOHU1jq6VB3JU9FgRG5hsqrEBs57OxP5dO7Eq6wsETA/p.jpeg",
                //     "https://uc348081394bb6a1918ef74e6d18.previews.dropboxusercontent.com/p/thumb/ACyjqtueIUHo9TkTFrev4-O-RW2pmZ5CXWHXBqysgkHanTJhGOSlGPE9kXF7_S6Sgx-ke6hwuENC5vndsDiT7NWTsAxDpOqCjDg-i8qrfN83wiYwNNBJUbpfgPaR1JM0I2KTPLTodLVyzhHeGsvF-rRp5KcMm4lw-SqNz__uKRBFws9jivU9RYmm2SlJruQCasBsYliO5HvL0fBnJuVMFPYkiXl2ETdkQHkmsFxpzYUJEg5L90et4ljHJlzf557Cin3aIYqPARhUG6hKxgaa-u2-zInQgbPIO52UHtst0taKpQkgFrtZkHmxyXl3srPDLl-LKkZ8oib6jEK5XOqeXVGmTFNQhwOyMJSPlIJJGwrItg/p.jpeg",
                //     "https://uc933373fcfa97d06c3211fc3c67.previews.dropboxusercontent.com/p/thumb/ACzYIhmuoTXqPyeOgCgrZJqWPtcjhNTGiWiDafBnEGwtdLZzU65rjo82CAjSkcUSRirsH7erxHZ0uZVou12bOJv-mlPVB0BDbaVX0uKN8bIFNnwm-I7RUGpIO0U6UI0z2ewTUOZeBeAModUkh9o7bHZ7bicMDFYhXjVXiMmnMeDmgbmguj1LX0SE7X8NibcvDIyfqRQO8yPopynIjxqBOw4J8mSW2NN625IihtfEHObCcM1KLrlpXEy_L-2rzMcO75fDuNWvp2D2DaV8ghKkzRpJMFr2YsnxbOWJAISpAjCTgoYf1k02_ZATQavjNOkCxD21Bm7eShT1S1fvWNvrkxlMIZcmNV0B1DylxxuXmsdXCw/p.jpeg",
                //     "https://uc65776aaf97fd257660ce37fb29.previews.dropboxusercontent.com/p/thumb/ACyCGGzRETayaSjePcWkFWL5bDNGOBy7sfVmGWcaCH3wFqfCvfrhTniM0OoTUjYj-y_w842ZIfH7BWVQvMAnUPC0jmfq8leiiMTSbCx2v6eZeuV-kQBqB6aLUrxo8sZeuOdESFbQnMONc0MmdoXTOtC65f_71e-xz5WHgfc7hjxreDj64JbFGoecDJjDu42kySueByyDLscqz0xFNEbTJcWH26xmugApWx8oBhEtttbjWQDRfazJ_XucQZFRzhA8Vnexhyx2dZHGiQBdIIOiqh_GUSFJguUh8DNgaN6pIcwT8BFBOyXWzk6ohNpNqpKFy1UrsJN9iLZr0KR16kBAuxkChDabdt1Def79XIKDALq6lw/p.jpeg",
                //     "https://uc85c7022b1ecde3b6b96b6b42dc.previews.dropboxusercontent.com/p/thumb/ACzhIh6MCaKpG-FNXMhKzhn9rOIijGizmteOrsFUiHQ2b_BuIgpVS3hUHfn3eOputhbPQgQLO17HQAPoSobQCm8wzolXpEAgAXTNFbGQ5leR4I0oDN7IbmWPhnR1qmTqMgF9HdAdIh92Z9ETCivgMyzDWFtEwabnQ5BJbtLPU9pCc65-jUwpz8gcrfb2T9V3vrBrvoAlWHrXV-yvIuGRHfNUJWExoN9NbpjDS8uOMgLAffFEgy7ygqB9gm4kCRdV76gCmArQmZ3iHPkmGtPvBRvLpCqVjKpv2TtGjhl3KB4Nrzf049aNpo6epGitRw-Z3q3V3fK6PyNHToR87BIuCEcZuWNM1PvVjWJu29Z6DSg0ZQ/p.jpeg",
                //     "https://ucfc6e27b06bfe36933ee561aff3.previews.dropboxusercontent.com/p/thumb/ACzVLuKu91MjNxn_r8Lr9PlVt6G_nAUsU_n8DrQzx6Hk_wSZ5b1QUyP_4rO2I8hgH_aHUBVlMzuqu4GHMc99Pe9Naslu4OMMXFzNNqOkcBgKn3ipp-gXqMp51k01_9BNGK2SjF5QO2lDoJISAdl2aAvPWP8k5kcbmN9t00WYdPIgMAwW4nKcUg2dC3zksRM1R3-zom38MMIsLscWieAkR00_QMD7FCfPENlQyF_sqpq89x24rOW6Ti07Cl4h9cweTQSQ6SVb14wXJJLeyQ0238bXC1473GP2O5oN7t4rz19QI7erW_NYxf14cDOHbh9EnOVeATF_yZiVKzluRF4Dm_ik0mSRkXYfv41qn-N5maegTw/p.jpeg",
                //     "https://uc132da31afa9bd0b12acad2fee6.previews.dropboxusercontent.com/p/thumb/ACz7jXLfSdKGr-FNHHFo1xXA-XP0IDiY7SMVSE9W2vWL06qzIOSVuNiFCaWt64AHLkzyJscAlGRN5yoAlPvy7paGVGG2PNmAE-SbKTngUVy1qBfS211W89ehka613ESsmVqaqslHLjRkVeE_7zTwkbZ_SeAMa466EHm4kHEooBqfPgsT4KaeQwEpb-9cso-SPYP88C2d67WxASMCgVsMSZdbx9l8fzEelyUMTZxOrsk_PpOUD7pdj3anV2lq9URIclNNtMaojIqjXhjVMFA82meiM1xsNUpqvNlfvtsdeRtHmA2SmEc3pOyvop8G4ROc74XF6mLo6PhyImkW2QEpzb2bUip7fOVmJBQrXJIr8os6CQ/p.jpeg",
                //     "https://ucb11ced1000b07f5100906e091a.previews.dropboxusercontent.com/p/thumb/ACw9VxXENHUlwrW2nnQ4ensiaol6l4S5l6tbPJVQyQpaVIID3ietFbaW3bNJ3L0Yo04qspqf0BRNrdWtqOa96hFKPp_3ZHg8qardTeE4cEA8N6JlmA-RaoGNJ1505Ggxd__i0Kso42Nv9D7wpMQmbcXIuPayKHzCCDWYIN7Zo16EiIu00x3PZ2NpmOXKE7UucFCRunp-x9LwsU9ic8dlxjuki5B3a_InDSovH-ZToCKrrrcRVXnfqf7BmMMJJ7117yoZ2P-5RWRTOclHxjiWAunQ1pfeZ4rtoaznMhw0NFu5D8dTvZFB1_O5J-hsJF_5giP4BH-MxAij0dXMSY0ajf9kgsAvST8QB3u6udOkT6h-qA/p.jpeg",
                // ];

                //             $urls=[
                //     "https://ucbd920d5ff86313c38298573685.previews.dropboxusercontent.com/p/thumb/ACybJAnaHrKoL4Hf1WPin232MdD0GgRLdFeiZKbM8PQSQkj5AQeEt9TQvwNf_qSLG8CYtCoY0scTdxOZgXPjHB0WMM1yPTT6j9QjWAYd8CmkHh0Dx8MQlsIRAXefoqjnGjlHmH_n4hrJYRb0jgLEHIJ1r8R-tMgviWXEG5VLxKY9HHPGWFgzZGEgVsoFQsOrgz0_lYmQMAlvp3tspRICnR5Y4svvRD1W8f6N4rS2dH_mjQ9045_sI-ba_hEfa1hvNIHVN1_l2XEi-vzYmT_xE_8F2Zkk3bKpMWrjfDx0mA-zGXm9d0M9Lo5smzH8LqG6mbOSikZd82WrcMio0oBTikZU6i3x4FIyheWntJpldSIllg/p.jpeg",
                //     "https://uc07556d362d132feab96dbbd173.previews.dropboxusercontent.com/p/thumb/ACxPGPNqWk-j_QqtVPUwxesHYgSYPjrDcjZLE9UltJ0LFWWRCwjGGHWIKj13XdVmrK942wAQiuDoP3FpRJs_o4YtvvhChfXE39Zjw8-VWUSQVYuITYI0VSARraY8zpzR7V6Enb_jlKcIiDeuVIAZHhhb8Cy3OdxkQhxwi4LcF9Fn3ZVOQ9pPFB8Zj8011Vir2vorm1Q2DWj7GLl-2_af03FhOAqPoNDl_x8MKAnh3_967zCfYtyqucyywpUNuC-OTo8hkL8nu-y7f1sw4K0EM7by4_v8Mqmm0NRryF_pSNvdHpLgIrWfz-yQRCP2yQa8bhdOViSaqOr8PSi2DNZ0rgmeEtNyAf439R_jDys-doVlFg/p.jpeg",
                //     "https://ucfe38ffff911814520188cad305.previews.dropboxusercontent.com/p/thumb/ACxOGVJAJhEEShSF70LhtvY99fNnw3yuXsKa3ibMKH10VDM35kRLFTDcj-IR_4Np7zDn7Btukautj6heR9gfPdG2fkSvoX1AiSeAId3-CIDr_baAap6RaGhxCoG0GJdbY4pYLGBzrrxwJt26B5_mfB2Po2wDIRJvE7HU65sgfQ7y5AqVyiXle8WwXNT4eyqG1NRF7BAWFs0zYTW0DZtPnNAt3Z9fbsUu8Sswlnh5VoxvCx62QalzCAz21Bd49ZUI_e0mLl4hFNhwkW__92rUUcIV2G2BH4OEm5dxlLC3XCYHyLDIhcjFvYlwOT2bNRX4IUvgbm0NFEYcDSzmp85OPRr_nq9eP41rPEBRTyI-Im0sRg/p.jpeg",
                //     "https://uce0091540be1829b836ed010561.previews.dropboxusercontent.com/p/thumb/ACzsINqoES4FdKMmfaQgTOe15BdA7F6KCXlBTC7JeNONwp3iVlOT_EB1s4iuPjkGHO7t0N9xIOgR7J6V6GiEPlPXm0vfvnsVJloVkx8rGjBV9b4lbvRacD6nacG71nTz7N9JfgzpgNEKvG_RSRC6KZCV2yg_e35RgyKoQ_X1kAd6h0sNQNvhAytGV12FEAIhTc9dcaI6rF5CFV-BHhH-x5ZaBVTHl-H1AjXD02bqBtMv5ucrthFc_yGrzAiRuvFt1r06cE0VRab-0xXq1trHxB47w9-pwjICjYLZWh_SpMe2bj4krw5_Fx93vOZFVtEUyx_vA3ZoIOslTCYN7pN3pmEz6aw9sUOsbFFK-1RPvC4t3A/p.jpeg",
                //     "https://uc7ae667d8aed52bc2778b24fcb0.previews.dropboxusercontent.com/p/thumb/ACxaIdTSW4A_pksm_aTPBTiOA0DBS9XAze8YsisJnM7LWSgaa_IwjBUNLk1YmojDndgRq0m8H7T-sZyKJL2yCk9FO4I0a7vt_8-AXS_0nSZ_AhFsJ4PFdxFkzyEXtKQXYPNRXm7jEX75pr7ghaxCkcswmm2BmaI_OB-c98-FkHC3_HqW0xU7VNeIJ1kllSHdpMP5ca-CEYOVeNrA449CXzODPaY9ZBpFJPsr-BqewixYCTV-ODYRjrV9k5AZ7gp9d2FFvYT-3dinUym3x9GBdrEL4T4tDgoi8ZGrR5U2JnRezjPQaqae7Wd752x0X5gCy6r1QvO5RhQ8IFYPlsL9n0dY28Z5YmXgCBTHqqSmOOJiSQ/p.jpeg",
                //     "https://ucc425cb3eefdf8f211b2e1073ac.previews.dropboxusercontent.com/p/thumb/ACwlZNxwST6liscstVcsO2c5TNltwb4BS3pPRbvBkWkAiHzwP2MGQOdetI7tHqLIeX_rzpqIXWzgZUmHAMdDo_j7MbAKctNhnPV6M-A2WPp122lIXhC-QSWJxhQ0viYTIjo7NInLtD9zxB8nIUY9qZkGD-KqJd55ch5Tx48vOEb_CrNj5xWwjLz-UsveZmOlcwKC1ajtVDbTPgUOPzSIGBuBb9KwxYt3pXQrajUHeV-U19PkvP4ibhMIVijP2eWUtNYXMigqFtkiUBCNC_g1Aiw7rgyJuL0wh9cCOANE8mGtIR6qulau9toxL0dgX9nYQwFV-8CxfBmWbA-3PuiwzeSmvl55I2iBxnXTIL3fGZjEuQ/p.jpeg",
                //     "https://uc2b7c9522af5ba4edf61e6e75ef.previews.dropboxusercontent.com/p/thumb/ACxTCkNzwrbSUpsh5UOgLZX11ECq7Cuuu1R-eB1st70Wb16NMcBRtKNXemHgrvY8LHPMMLDjcz3NCTgW3QOrTO0UJ_Y_yfnTy-TIkg73hi_Ii-FIkjey7HqozgHKtDAgu2C2DKqrglJhhZ-KHzb23mMmwDJ-d4U8Ir1gX8KBJnEe70dRUNNN873-6freXBsEIbKL64ydF7RliZvNJUETEpj9mOaeSVgfrFeRkF9Bys3tq1KlNJa3QIlJVKoZoUR8Klvp_t-vo6tYliR2KI83Km9vIN-2i0x6O00XV9Sn_ppdS1J3AD7DJil6UDLgkjVvAcE-yvuQbIPwOwJ_KzvgnDUAutinZ5DH-C70O-xT8eKEMA/p.jpeg",
                //     "https://uc2d0ce83594c82856afeb07e065.previews.dropboxusercontent.com/p/thumb/ACyiH3dAw0096cJWDAtMjsBOnQwmT71wK3PbLaEw-n4xcQ9Husfp27eqyW8RuHCor9l6Fh9_T1U2kavnheG0x7N6OPcG35Ga8fozB7iyLMuhiszDLTmOuFf3x4sAiAg163P9L5pJylhADGeL--bxdZ-qY39jhQH46Du98qMe_ttrsBWJCTnKq7vT3_kFNWZ_hF7wnkc1CjgPUt05eS2AYhvBjEUZ92A0vi6MTg-TOVMVlaiXJD_WlF3ua2asQRJAxfnkVT-m_uG6pgouGswy8M6TIDzpzsEUBA3x1-ivgELTVyckX4FMxn3aY17Mr91hh92p76WyolwmM_Rxd-CCw4bq5_-n6YJFS31e7VzfOLVHiA/p.jpeg",
                //     "https://uc026dcdc0956311e853aa04a212.previews.dropboxusercontent.com/p/thumb/ACyK9TZf8nGe4_eGTtmRTPBfEmgtD6VaHKnTisTYa2qe-9j_tBJR1uW6QWDfX1Lwc0AnjoXQF92yMwn529FH-EGBZbhpB2e_9wAzJvnTT1KgU8xa2wKrGI5B90i_hOAk0UKwbvZJXTCv6qqRHNDXBn6WNtk8-sh6Df0g7F3r6BTOxiJvnH7kyDUtksxNA9eNDolRKxte4Pn0kIKk1Vj7sVzlLceUFkp_UXRdd_SzXtYm5ggio-VoKV3_zqBeTG9allEAFUYo8m8vrKpDgLYcKYOoto9m9F-e_E_4Dpm5lTCbSCfuLcN6_twa-0luY3pnWsn0YGXkpTcj2bpQnwpEBZAZJz_ZqukK92vgbGVkZ50KJA/p.jpeg",
                // ];
            //   }
            // dd($urls);
            unset($input['other_product_image_locator']);
            $input['main_product_image_locator'][0]['media_location']=$urls[0];
            if(isset($urls[1])){$input['other_product_image_locator_1'][0]['media_location']=$urls[1];}
            if(isset($urls[2])){$input['other_product_image_locator_2'][0]['media_location']=$urls[2];}
            if(isset($urls[3])){$input['other_product_image_locator_3'][0]['media_location']=$urls[3];}
            if(isset($urls[4])){$input['other_product_image_locator_4'][0]['media_location']=$urls[4];}
            if(isset($urls[5])){$input['other_product_image_locator_5'][0]['media_location']=$urls[5];}
            if(isset($urls[6])){$input['other_product_image_locator_6'][0]['media_location']=$urls[6];}
            if(isset($urls[7])){$input['other_product_image_locator_7'][0]['media_location']=$urls[7];}
            if(isset($urls[8])){$input['other_product_image_locator_8'][0]['media_location']=$urls[8];}

            $index = 0;
            array_walk_recursive($input, function (&$value, $key) use ($urls, &$index) {
                // if ($key === 'media_location') {
                if ($key === 'media_location' && isset($urls[$index])) {
                    $value = $urls[$index];
                    $index++;
                }
            });

            // dd(json_encode($input));
            $clean=$this->cleanAmazonPayload($input);
            //  dd($clean);

            if($onlydraft==false){
                $result=$this->amazonsubmitDraftProcess($clean,$sku,$productType);
                return response()->json(['status' => 'success','result'   => $result], 200);
            }
            else{
                $skuExists=Product::where('sku',$sku)->first();
                if(!$skuExists){
$imageKeys = [
    'main_product_image_locator',
    'other_product_image_locator_1',
    'other_product_image_locator_2',
    'other_product_image_locator_3',
    'other_product_image_locator_4',
    'other_product_image_locator_5',
    'other_product_image_locator_6',
    'other_product_image_locator_7',
    'other_product_image_locator_8',
];

$photos = [];

foreach ($imageKeys as $key) {
    if (!empty($clean[$key][0]['media_location'])) {
        $photos[] = $clean[$key][0]['media_location'];
    }
}

                $product = Product::updateOrCreate(
                    [
                    'title' => $clean['item_name'][0]['value'],
                    'sku' => $sku,
                    'description' => $clean['product_description'][0]['value'],
                    'photos' => json_encode($photos),
                    'unit_price' => $clean['list_price'][0]['value'],
                    'purchase_price' => $clean['purchasable_offer'][0]['discounted_price'][0]['schedule'][0]['value_with_tax']??0
                    ]);

                    // CREATE A ENTRY FOR AMAZON LISTING STATUS
            $listingStatus = new MarketplaceListingStatus();
            $listingStatus->create([
            'marketplace'   => 'Amazon',
            'sku'           => $sku,
            'status'        => 'Draft',
            'payload_data'  => json_encode($clean)
            ]);

            // CREATE A ENTRY FOR AMAZON LISTING STATUS

            return response()->json(['status' => 'success','result'   => 'drafted'], 200);
                }
                else{
                    return response()->json(['status' => 'success','result'   => 'product already exists in draft'], 200);
                }

            }
        }

        public function cleanAmazonPayload($data) {
        if (!is_array($data)) {
            return $data;
        }

        $cleaned = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                // Handle array of objects (Amazon's typical structure)
                if (isset($value[0]) && is_array($value[0])) {
                    $cleanedItems = [];

                    foreach ($value as $item) {
                        if (is_array($item)) {
                            // Recursively clean the entire item including nested arrays
                            $cleanedItem = SELF::cleanAmazonPayload($item);

                            // Check if the cleaned item has any meaningful data
                            // Meaningful data = anything other than marketplace_id and language_tag
                            $meaningfulKeys = array_diff(
                                array_keys($cleanedItem),
                                ['marketplace_id', 'language_tag']
                            );

                            // Also check if meaningful keys themselves contain actual data
                            $hasRealData = false;
                            foreach ($meaningfulKeys as $meaningfulKey) {
                                $meaningfulValue = $cleanedItem[$meaningfulKey];
                                // If it's an array, check if it's not empty
                                if (is_array($meaningfulValue)) {
                                    if (!empty($meaningfulValue)) {
                                        $hasRealData = true;
                                        break;
                                    }
                                }
                                // If it's a scalar value, it's real data
                                else {
                                    $hasRealData = true;
                                    break;
                                }
                            }

                            if ($hasRealData) {
                                $cleanedItems[] = $cleanedItem;
                            }
                        } else {
                            // Handle non-array items in the list
                            if ($item !== null) {
                                $cleanedItems[] = $item;
                            }
                        }
                    }

                    // Only keep the parent field if it has meaningful items
                    if (!empty($cleanedItems)) {
                        $cleaned[$key] = $cleanedItems;
                    }
                } else {
                    // Handle simple associative array or other array types
                    $cleanedValue = SELF::cleanAmazonPayload($value);
                    // For simple arrays, keep if not empty
                    if (!empty($cleanedValue)) {
                        $cleaned[$key] = $cleanedValue;
                    }
                }
            } else {
                // Keep non-null scalar values
                if ($value !== null) {
                    $cleaned[$key] = $value;
                }
            }
        }

        return $cleaned;
    }


        private function mergeIntoSampleAttributes(array $sample, array $input, string $marketplaceId): array
    {
        $payload = $sample;
        $final=[];
        foreach ($input as $key => $eInput) {
            $inputValue=$eInput;
            $sample1=$sample[$key];
            // $final=array_merge($inputValue,$sample1);
            if(isset($sample1[0]["value"])){
                $final[$key]=$sample1;
                $final[$key][0]["value"]=$inputValue[0]["value"];
            }

            if(isset($sample1[0]["type"])){
                $final[$key]=$sample1;
                $final[$key][0]["type"]=$inputValue[0]["type"];
            }

            if(isset($sample1[0]["type"]) && isset($sample1[0]["value"])){
                $final[$key]=$sample1;
                $final[$key][0]["value"]=$inputValue[0]["value"];
                $final[$key][0]["type"]=$inputValue[0]["type"];
            }

            if(isset($sample1[0]["unit"])){
                $final[$key]=$sample1;
                $final[$key][0]["unit"]=$inputValue[0]["unit"];
            }

            if(isset($sample1[0]["unit"]) && isset($sample1[0]["value"])){
                $final[$key]=$sample1;
                $final[$key][0]["value"]=$inputValue[0]["value"];
                $final[$key][0]["unit"]=$inputValue[0]["unit"];
            }

            if(is_array($sample1) && $key=='bullet_point')
            {
                for($i=0;$i<count($sample1);$i++){
                    $final[$key][$i]["value"]=$inputValue[$i]["value"];
                }
            }

            if(is_array($sample1) && $key=='main_product_image_locator')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }


            if(is_array($sample1) && $key=='other_product_image_locator_1')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }

            if(is_array($sample1) && $key=='other_product_image_locator_2')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }

            if(is_array($sample1) && $key=='other_product_image_locator_3')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }

            if(is_array($sample1) && $key=='other_product_image_locator_4')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }

            if(is_array($sample1) && $key=='other_product_image_locator_5')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }

            if(is_array($sample1) && $key=='other_product_image_locator_6')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }

            if(is_array($sample1) && $key=='other_product_image_locator_7')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }

            if(is_array($sample1) && $key=='other_product_image_locator_8')
            {
                $final[$key][0]["media_location"]=$inputValue[0]["media_location"];
            }

            if(isset($sample1[0]["quantity"]) && isset($sample1[0]["fulfillment_channel_code"]) && $key=="fulfillment_availability"){
            $final[$key]=$sample1;
                $final[$key][0]["quantity"]=$inputValue[0]["quantity"];
                $final[$key][0]["fulfillment_channel_code"]=$inputValue[0]["fulfillment_channel_code"];
            }

            // isset($sample1[0]["currency"]) && isset($sample1[0]["our_price"]) &&
            if(isset($sample1[0]['currency']) && $key=="purchasable_offer" && isset($sample1[0]['our_price'][0]['schedule'][0]['value_with_tax'])){
                $final[$key]=$sample1;
                $final[$key][0]['currency']=$inputValue[0]['currency'];
                $final[$key][0]['our_price'][0]['schedule'][0]['value_with_tax']=$inputValue[0]['our_price'][0]['schedule'][0]['value_with_tax'];
            }

            if (is_array($sample1) && $key == "item_package_dimensions") {
        $final[$key] = $sample1; // पहले copy कर लिया

        foreach ($sample1[0] as $keyIndex => $subkey) {
            if (isset($inputValue[0][$keyIndex]["value"])) {
                $final[$key][0][$keyIndex]["value"] =
                    $inputValue[0][$keyIndex]["value"];
            }

            if (isset($inputValue[0][$keyIndex]["unit"])) {
                $final[$key][0][$keyIndex]["unit"] =
                    $inputValue[0][$keyIndex]["unit"];
            }
        }
    }

        }
        // dd($final);
        return $final;
    }

    private function flattenArray(array $array): array {
        foreach ($array as $key => $value) {
            // If it's an array with only one item
            if (is_array($value) && count($value) === 1) {
                $inner = reset($value); // get the first element

                // If the inner value is an array with 'value' key, replace with it
                if (is_array($inner) && isset($inner['value'])) {
                    $array[$key] = $inner['value'];
                }
                // If the inner value is an array with single element, recurse
                elseif (is_array($inner) && count($inner) === 1) {
                    $array[$key] = SELF::flattenArray($inner);
                }
                else {
                    $array[$key] = $inner;
                }
            }
            // If value is array with multiple items, recurse
            elseif (is_array($value)) {
                $array[$key] = SELF::flattenArray($value);
            }
        }

        return $array;
    }
    public function amazonsubmitDraftProcess($payload,$sku,$productType){
            $amazon = new AmazonProductService();

            $response = $amazon->itempushAsDraft($sku,$productType ,$payload);
            $hasErrors = isset($response['errors']) && !empty($response['errors']);
$photos = [];

$imageKeys = [
    'main_product_image_locator',
    'other_product_image_locator_1',
    'other_product_image_locator_2',
    'other_product_image_locator_3',
    'other_product_image_locator_4',
    'other_product_image_locator_5',
    'other_product_image_locator_6',
    'other_product_image_locator_7',
    'other_product_image_locator_8',
];

foreach ($imageKeys as $key) {
    if (
        isset($payload[$key][0]['media_location']) &&
        !empty($payload[$key][0]['media_location'])
    ) {
        $photos[] = $payload[$key][0]['media_location'];
    }
}

// $photoString = implode(',', $photos);

            if($response['submissionId']){
                $product = Product::updateOrCreate(
                    [
                    'title' => $payload['item_name'][0]['value'],
                    'sku' => $sku,
                    'description' => $payload['product_description'][0]['value'],
                    // 'photos' => $payload['main_product_image_locator'][0]['media_location'].','.$payload['other_product_image_locator_1'][0]['media_location'].','.$payload['other_product_image_locator_2'][0]['media_location'].','.$payload['other_product_image_locator_3'][0]['media_location'].','.$payload['other_product_image_locator_4'][0]['media_location'].','.$payload['other_product_image_locator_5'][0]['media_location'].','.$payload['other_product_image_locator_6'][0]['media_location'].','.$payload['other_product_image_locator_7'][0]['media_location'].','.$payload['other_product_image_locator_8'][0]['media_location'],
                            'photos' =>json_encode($photos),
                    'unit_price' => $payload['list_price'][0]['value'],
                    'purchase_price' => $payload['purchasable_offer'][0]['discounted_price'][0]['schedule'][0]['value_with_tax']??0
                    ]);
            }

            // CREATE A ENTRY FOR AMAZON LISTING STATUS
            $listingStatus = new MarketplaceListingStatus();
            $listingStatus->create([
            'marketplace'   => 'Amazon',
            'sku'           => $sku,
            'status'        => $hasErrors ? json_encode($response['errors'], JSON_UNESCAPED_UNICODE) : ($response['status'] ?? 'SUCCESS'),
            'submissionId'  => $hasErrors ? '' : ($response['submissionId'] ?? ''),
            'issues'=> $hasErrors ? '' : json_encode($response['issues'] ?? [], JSON_UNESCAPED_UNICODE),
            'payload_data'  => json_encode($payload ?? [], JSON_UNESCAPED_UNICODE)
            ]);

            // CREATE A ENTRY FOR AMAZON LISTING STATUS
            return $response;
        }


        public function amazonsubmitDraftProcess1(Request $request){
            $amazon = new AmazonProductService();
        $sku=$request->sku[0]['value'];
        $productType=$request->product_type;
            // $flatInput = $request->all()->except('sku','product_type'); // Laravel auto-parses nested names
            $flatInput = Arr::except($request->all(), ['sku', 'product_type','_token','button']);
            // $flatInput=$flatInput['amazon_attributes'];
            $payload = $flatInput;

        foreach ($flatInput as $attribute => $entries) {
            if (is_array($entries)) {
                foreach ($entries as $index => $entry) {
                    foreach ($entry as $key => $value) {
                        if (is_array($value)) {
                            foreach ($value as $subKey => $subVal) {
                                $payload[$attribute][$index][$key][$subKey] = $this->unwrapValue($subVal);
                            }
                        } else {
                            $payload[$attribute][$index][$key] = $this->unwrapValue($value);
                        }
                    }
                }
            }
        }

        // $issues = $amazon->ItemValidationPreview($sku, $productType, $payload);

            $response = $amazon->itempushAsDraft($sku,$productType ,$payload);
            $hasErrors = isset($response['errors']) && !empty($response['errors']);

            // CREATE A ENTRY FOR AMAZON LISTING STATUS
            $listingStatus = new MarketplaceListingStatus();
            $listingStatus->create([
            'marketplace'   => 'Amazon',
            'sku'           => $sku,
            'status'        => $hasErrors ? json_encode($response['errors'], JSON_UNESCAPED_UNICODE) : ($response['status'] ?? 'SUCCESS'),
            'submissionId'  => $hasErrors ? '' : ($response['submissionId'] ?? ''), 'issues'=> $hasErrors ? '' : json_encode($response['issues'] ?? [], JSON_UNESCAPED_UNICODE),
            ]);

            // CREATE A ENTRY FOR AMAZON LISTING STATUS
            return response()->json($response);
        }

    public function parseAmazonFields(array $schema, array $defs = [], string $prefix = ''): array
    {
        $fields = [];

        foreach ($schema['properties'] ?? [] as $key => $meta) {
            $fullKey = $prefix ? "{$prefix}.{$key}" : $key;

            // Resolve $ref if present
            if (isset($meta['$ref'])) {
                $refKey = str_replace('#/$defs/', '', $meta['$ref']);
                $meta = $defs[$refKey] ?? [];
            }

            // Handle array of localized objects
            if (($meta['type'] ?? null) === 'array' && isset($meta['items']['properties'])) {
                $nested = $this->parseAmazonFields($meta['items'], $defs, $fullKey);
                $fields = array_merge($fields, $nested);
                continue;
            }

            // Extract enums and labels
            $enumOptions = [];
            foreach ($meta['anyOf'] ?? [] as $optionSet) {
                if (isset($optionSet['enum'], $optionSet['enumNames'])) {
                    $enumOptions = array_combine($optionSet['enum'], $optionSet['enumNames']);
                    break;
                }
            }

            $fields[] = [
                'key' => $fullKey,
                'title' => $meta['title'] ?? $key,
                'description' => $meta['description'] ?? '',
                'type' => $meta['type'] ?? 'string',
                'required' => in_array($key, $schema['required'] ?? []),
                'enumOptions' => $enumOptions,
                'editable' => $meta['editable'] ?? true,
                'hidden' => $meta['hidden'] ?? false,
                'examples' => $meta['examples'] ?? [],
                'minLength' => $meta['minLength'] ?? null,
                'maxLength' => $meta['maxLength'] ?? null,
            ];
        }

        return $fields;
    }

    public function renderAmazonForm(array $fields): string
    {
        $html = '<form method="POST"><table cellpadding="6" cellspacing="0" border="1">';
        $html .= '<thead><tr><th>ID</th><th>Field</th><th>Input</th></tr></thead><tbody>';

        foreach ($fields as $key=>$field) {
            if ($field['hidden']) continue;

            $name = strtolower(str_replace('.', '_', $field['key']));
            $label = $field['title'];
            $desc = $field['description'];
            $required = $field['required'] ? 'required' : '';
            $examples = implode(', ', $field['examples']);

            $html .= "<tr><td>{$key}</td><td><strong>{$label}</strong><br><small>{$desc}</small><br><em>e.g. {$examples}</em></td><td>";

            if (!empty($field['enumOptions'])) {
                $html .= "<select name=\"{$name}\" {$required}>";
                foreach ($field['enumOptions'] as $value => $label) {
                    $html .= "<option value=\"{$value}\">{$label}</option>";
                }
                $html .= "</select>";
            } else {
                $html .= "<input type=\"text\" name=\"{$name}\" {$required} />";
            }

            $html .= "</td></tr>";
        }

        $html .= '</tbody></table><br><button type="submit">Submit</button></form>';
        return $html;
    }

    public function testform(){

        $amazon = new AmazonProductService();
            $schema = $amazon->getschemaByProductType('SPEAKER_AMPLIFIER_STAND');
            $schemaJson=json_decode($schema['schema_definition'],true);
            // dd($schemaJson);
            // $masterSchema=json_decode($schema['schema_master'],true);
            // $propertyGroups=$masterSchema['propertyGroups'];
            // $required = $schemaJson['required'] ?? [];

        $fields = $this->parseAmazonFields($schemaJson);
        $html = $this->renderAmazonForm($fields);

        return response($html);

    }

    }
