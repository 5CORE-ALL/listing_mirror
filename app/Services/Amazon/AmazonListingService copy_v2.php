<?php

namespace App\Services\Amazon;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Services\Amazon\Cache;
use Illuminate\Support\Str;
use App\Helpers\AmazonSchemaHelper;


class AmazonListingService
{
     protected AmazonSchemaHelper $schemaHelper;
    protected $channel;
    protected $marketplaceId;
    protected $sellerId;
    protected $accessToken;

    public function __construct($channel,AmazonSchemaHelper $schemaHelper)
    {
        $this->channel = $channel;
         $this->schemaHelper = $schemaHelper;
        $this->marketplaceId = config("channel.{$channel}.marketplace_id");
        $this->sellerId = config("channel.{$channel}.seller_id");
        $this->accessToken = config("channel.{$channel}.access_token", 'default_token');
    }

    public function createDraftListing(Product $product)
    {
        $stock = ProductStock::where('product_id', $product['id'])->first();
        if (!$stock || !$stock->sku) {
            Log::channel('amazon')->error('SKU missing for product', [
                'product_id' => $product['id'],
                'channel'    => $this->channel,
            ]);
            return;
        }
        $sku = $stock->sku;
        $accessToken = $this->getAccessToken();

        if (!$accessToken) {
            Log::channel('amazon')->error('Access token retrieval failed', ['sku' => $sku, 'channel' => $this->channel,]);
            return;
        }
        $keyword = $this->detectProductType($product);
        $productType = $this->getProductTypeSchemaKeyword($keyword);
        $schemaUrl = $this->getProductTypeSchemaUrl($productType['productTypes'][0]['name']);        
        // dd($schemaUrl);
        $schema = $this->getProductSchema($schemaUrl['schema']['link']['resource']);        
        $attributes = $this->schemaHelper->mapToAmazonSchema($product, $schema);
        $mappingReport = $this->generateMappingReport($product, $schema, $attributes);

            
            if (empty($attributes)) {
                Log::channel('amazon')->error('Schema mapping failed', [
                    'product_id' => $product->id,
                    'sku' => $sku,
                ]);
                return ['success' => false, 'error' => 'Schema mapping failed'];
            }
            // dd($attributes);
        $payload=$attributes;
        $validatePreview = $this->ItemValidationPreview($sku,$productType['productTypes'][0]['name'],$payload);
        dd($validatePreview);
        // dd($payload);
        $response = Http::withoutVerifying()
            ->withHeaders([
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'x-amz-access-token' => $accessToken,
            ])->withToken($accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->put("/listings/2021-08-01/items/{$this->sellerId}/{$sku}?marketplaceIds=".env('SPAPI_LWA_MARKETPLACE_ID')."&issueLocale=en_US", [
                'productType'    => $productType['productTypes'][0]['name'],
                'issueLocale' => 'en_US',
                'marketplaceIds' => [env('SPAPI_LWA_MARKETPLACE_ID')],
                'attributes'     => $payload,
                'listingStatus'  => 'DRAFT',
            ]);

        if ($response->successful()) {
            Log::channel('amazon')->info('Draft listing created', [
                'sku'      => $sku,
                'channel'  => $this->channel,
                'response' => $response->json(),
            ]);
        } else {
            Log::channel('amazon')->error('Draft listing failed', [
                'sku'     => $sku,
                'channel' => $this->channel,
                'error'   => $response->body(),
            ]);
        }


        return $response->json();
    }

    protected function detectProductType(Product $product)
    {
        $category = Category::where('id', $product->category_id)->first();
        $categoryName = $category?->category_translations->first()?->name
            ?? $category?->name
            ?? 'generic';
        return $categoryName;
        // return match (strtolower($categoryName)) {
        //     'Books' => 'book',
        //     'Electronics' => 'electronics_accessory',
        //     'multitool' => 'MULTITOOL',
        //     default => 'generic',
        // };
    }

    public function getAccessToken(): string
    {
        $url = 'https://api.amazon.com/auth/o2/token';
        $response = Http::withoutVerifying()->asForm()->post($url, [
            'grant_type' => 'refresh_token',
            'refresh_token' => env('SPAPI_LWA_REFRESH_TOKEN'),
            'client_id' => env('SPAPI_LWA_CLIENT_ID'),
            'client_secret' => env('SPAPI_LWA_CLIENT_SECRET'),
        ]);
        // $response = Http::asForm()->post($url, [
        //     'grant_type' => 'refresh_token',
        //     'refresh_token' => $this->refreshToken,
        //     'client_id' => $this->clientId,
        //     'client_secret' => $this->clientSecret,
        // ]);
        $data = $response->json();
        return $data['access_token'];
    }

    private function makeApiRequest(string $endpoint, bool $isexternal = false, string $method = 'GET', array $params = [], array $payload = [], bool $useSandbox = false)
    {
        $token = $this->getAccessToken();
        $baseUrl = $useSandbox
            ? 'https://sandbox.sellingpartnerapi-na.amazon.com'
            : 'https://sellingpartnerapi-na.amazon.com';

        $url = $isexternal ? "{$endpoint}" : "{$baseUrl}{$endpoint}";
        $query = http_build_query($params);

        try {
            $client = Http::withoutVerifying()->withToken($token)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'x-amz-access-token' => $token,
                ]);

            $fullUrl = $query ? "{$url}?{$query}" : $url;

            $response = match (strtoupper($method)) {
                'POST' => $client->post($fullUrl, $payload),
                'PUT'  => $client->put($fullUrl, $payload),
                'DELETE' => $client->delete($fullUrl, $payload),
                default => $client->get($fullUrl, $params),
            };

            // Debug output
            // dd(response()->json([
            //     'status' => $response->status(),
            //     'successful' => $response->successful(),
            //     'response_body' => $response->json() ?? $response->body(),
            //     'request_data' => $payload ?: $params,
            //     'headers_sent' => $response->transferStats->getRequest()->getHeaders(),
            //     'sandbox' => $useSandbox,
            // ]));

            return $response->json();
        } catch (\Exception $e) {
            Log::error("SP-API Request Error [{$method} {$endpoint}]: " . $e->getMessage());
            return null;
        }
    }


    protected function getallproductTypes()
    {
        $endpoint = '/definitions/2020-09-01/productTypes';
        $params = ['marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),];
        $productTypes = $this->makeApiRequest($endpoint, false, 'GET', $params, [], false);
        return $productTypes;
    }


    protected function getProductTypeSchemaKeyword($keywords)
    {
        $params = [
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'keywords' => $keywords,
            'locale' => 'en_US'
        ];
        $productTypes = $this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes", true, 'GET', $params, [], false);
        return $productTypes;
    }

    protected function getProductTypeSchemaUrl($productType)
    {

        $params = [
            'marketplaceIds' => env('SPAPI_LWA_MARKETPLACE_ID'),
            'sellerId' => env('SPAPI_LWA_SELLER_ID'),
            'requirements' => 'LISTING',
            'requirementsEnforced' => 'ENFORCED',
            'productTypeVersion' => 'LATEST',
            'locale' => 'DEFAULT'
        ];
        $productTypes = $this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes/{$productType}", true, 'GET', $params, [], false);
        // $productTypes=$this->makeApiRequest("https://sellingpartnerapi-na.amazon.com/definitions/2020-09-01/productTypes?keywords={$productType}&marketplaceIds=".env('SPAPI_LWA_MARKETPLACE_ID')."&locale=en_US",true,'GET', $params,[],false);
        return $productTypes;
    }

    protected function getProductSchema($schemaUrl)
    {
        $response = Http::withoutVerifying()->acceptJson()->get($schemaUrl);
        if ($response->successful()) {return $response->json();}
        throw new \Exception("Failed to fetch product schema: " . $response->status() . " - " . $response->body());
    }


    protected function getProductTypeSchema0(string $productType): array
    {
        // Build endpoint dynamically
        $endpoint = "/definitions/2020-09-01/productTypes/{$productType}";

        // Query parameters
        $queryParams = [
            'marketplaceIds'       => [$this->marketplaceId],
            'sellerId'             => $this->sellerId,
            'requirements'         => 'LISTING',
            'requirementsEnforced' => 'ENFORCED',
            'productTypeVersion'   => 'LATEST',
            'locale'               => 'DEFAULT',
        ];

        // Optional: cache the response for performance
        $cacheKey = "product_type_schema_{$productType}_{$this->marketplaceId}";
        $response = Http::withoutVerifying()
            ->withToken($this->accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->get($endpoint, $queryParams);

        return $response->json('schema') ?? [];
    }

    protected function Old(string $productType)
    {
        // Ideally cache this response
        $testUrl = "definitions/2020-09-01/productTypes/MULTITOOL?marketplaceIds={{marketplace}}&sellerId={{sellerId}}&requirements=LISTING&requirementsEnforced=ENFORCED&productTypeVersion=LATEST&locale=DEFAULT";
        $response = Http::withoutVerifying()->withToken($this->accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->get($testUrl, ['marketplaceIds' => [$this->marketplaceId],]);
        // $endpoint = '/definitions/2020-09-01/productTypes/'.$productType;
        // $params = [
        //     'marketplaceId' => $this->marketplaceId,
        //     'sellerId' => $this->sellerId
        //     ];
        // $result= $this->makeApiRequest($endpoint,false,'GET', $params,[],false);
        // return $result->json()['schema'] ?? [];
        return $response['schema'] ?? [];
    }



    public function ItemValidationPreview($sku, $productType, $payload)
    {
        $accessToken = $this->getAccessToken();
        $response = Http::withoutVerifying()
            ->withHeaders([
                'Authorization' => "Bearer {$accessToken}",
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
                'x-amz-access-token' => $accessToken,
            ])
            ->withToken($accessToken)
            ->baseUrl('https://sellingpartnerapi-na.amazon.com')
            ->put("/listings/2021-08-01/items/" . env('SPAPI_LWA_SELLER_ID') . "/{$sku}?marketplaceIds=" . env('SPAPI_LWA_MARKETPLACE_ID') . "&mode=VALIDATION_PREVIEW&issueLocale=en_US", [
                "productType" => $productType,
                // "requirements" => "LISTING", //Publishing live listings with price and stock
                "requirements" => "LISTING_PRODUCT_ONLY", //Bulk upload of catalog data only
                "attributes" =>  $payload
            ]);
        return $response->json();
    }

     /**
     * Generate comprehensive mapping report
     */
    protected function generateMappingReport(Product $product, array $schema, array $mappedAttributes): array
    {
        $matcher = new \App\Helpers\SmartFieldMatcher($product, $this->extractSchemaProperties($schema));
        
        $report = [
            'product_info' => [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category?->name,
                'brand' => $product->brand?->name
            ],
            'mapping_coverage' => $this->calculateCoverage($schema, $mappedAttributes),
            'field_details' => $this->getFieldMappingDetails($matcher, $schema),
            'quality_score' => $this->calculateQualityScore($mappedAttributes, $schema),
            'recommendations' => $matcher->getOptimizationRecommendations()
        ];
        
        return $report;
    }

    /**
     * Calculate mapping coverage statistics
     */
    protected function calculateCoverage(array $schema, array $mappedAttributes): array
    {
        $requiredFields = $schema['required'] ?? [];
        $totalFields = count($schema['properties'] ?? []);
        $mappedCount = count($mappedAttributes);
        
        $requiredMapped = 0;
        foreach ($requiredFields as $field) {
            if (isset($mappedAttributes[$field])) {
                $requiredMapped++;
            }
        }
        
        return [
            'total_fields' => $totalFields,
            'mapped_fields' => $mappedCount,
            'required_fields' => count($requiredFields),
            'required_mapped' => $requiredMapped,
            'overall_percentage' => round(($mappedCount / max($totalFields, 1)) * 100, 2),
            'required_percentage' => round(($requiredMapped / max(count($requiredFields), 1)) * 100, 2)
        ];
    }

    /**
     * Get detailed field mapping information
     */
    protected function getFieldMappingDetails($matcher, array $schema): array
    {
        $details = [];
        
        foreach ($schema['properties'] ?? [] as $field => $config) {
            $confidence = $matcher->getFieldConfidence($field);
            $value = $matcher->findBestMatch($field);
            $required = in_array($field, $schema['required'] ?? []);
            
            $details[$field] = [
                'required' => $required,
                'mapped' => $value !== null,
                'confidence' => $confidence,
                'status' => $this->getFieldStatus($confidence, $value, $required),
                'value_preview' => $this->getValuePreview($value),
                'suggestions' => $confidence < 0.6 ? $matcher->getSuggestionsForField($field) : null
            ];
        }
        
        return $details;
    }

    /**
     * Determine field mapping status
     */
    protected function getFieldStatus(float $confidence, $value, bool $required): string
    {
        if ($value === null) {
            return $required ? 'missing_required' : 'missing_optional';
        }
        
        if ($confidence >= 0.8) return 'excellent';
        if ($confidence >= 0.6) return 'good';
        if ($confidence >= 0.4) return 'fair';
        return 'poor';
    }

    /**
     * Get safe preview of mapped value
     */
    protected function getValuePreview($value): ?string
    {
        if ($value === null) return null;
        
        if (is_string($value)) {
            return strlen($value) > 100 ? substr($value, 0, 100) . '...' : $value;
        }
        
        if (is_numeric($value)) {
            return (string) $value;
        }
        
        if (is_array($value)) {
            return 'Array with ' . count($value) . ' items';
        }
        
        return 'Complex value';
    }

    /**
     * Calculate overall mapping quality score
     */
    protected function calculateQualityScore(array $mappedAttributes, array $schema): array
    {
        $requiredFields = $schema['required'] ?? [];
        $scores = [];
        
        // Required field completion score (40% weight)
        $requiredMapped = 0;
        foreach ($requiredFields as $field) {
            if (isset($mappedAttributes[$field])) {
                $requiredMapped++;
            }
        }
        $scores['required_completion'] = [
            'score' => count($requiredFields) > 0 ? ($requiredMapped / count($requiredFields)) * 100 : 100,
            'weight' => 40
        ];
        
        // Field confidence score (30% weight)
        $matcher = new \App\Helpers\SmartFieldMatcher($this->product ?? new Product(), $this->extractSchemaProperties($schema));
        $totalConfidence = 0;
        $fieldCount = 0;
        
        foreach (array_keys($mappedAttributes) as $field) {
            $totalConfidence += $matcher->getFieldConfidence($field);
            $fieldCount++;
        }
        
        $scores['confidence'] = [
            'score' => $fieldCount > 0 ? ($totalConfidence / $fieldCount) * 100 : 0,
            'weight' => 30
        ];
        
        // Coverage score (20% weight)
        $scores['coverage'] = [
            'score' => (count($mappedAttributes) / count($schema['properties'] ?? [])) * 100,
            'weight' => 20
        ];
        
        // Data quality score (10% weight)
        $scores['data_quality'] = [
            'score' => $this->assessDataQuality($mappedAttributes),
            'weight' => 10
        ];
        
        // Calculate weighted average
        $totalWeightedScore = 0;
        foreach ($scores as $component) {
            $totalWeightedScore += ($component['score'] * $component['weight'] / 100);
        }
        
        return [
            'overall_score' => round($totalWeightedScore, 2),
            'components' => $scores,
            'grade' => $this->getQualityGrade($totalWeightedScore)
        ];
    }

    /**
     * Assess data quality of mapped attributes
     */
    protected function assessDataQuality(array $mappedAttributes): float
    {
        $qualityScores = [];
        
        foreach ($mappedAttributes as $field => $value) {
            $score = 100;
            
            // Check if value is properly formatted array
            if (!is_array($value) || empty($value)) {
                $score -= 30;
                continue;
            }
            
            $firstValue = $value[0] ?? [];
            
            // Check if required Amazon format is present
            if (!isset($firstValue['value'])) {
                $score -= 40;
            } else {
                // Check value quality
                $actualValue = $firstValue['value'];
                if (empty($actualValue) || $actualValue === 'TBD' || $actualValue === 'N/A') {
                    $score -= 20;
                }
                
                // Check string length appropriateness
                if (is_string($actualValue)) {
                    if (strlen($actualValue) < 3) $score -= 10;
                    if (strlen($actualValue) > 2000) $score -= 10;
                }
            }
            
            $qualityScores[] = max(0, $score);
        }
        
        return count($qualityScores) > 0 ? array_sum($qualityScores) / count($qualityScores) : 0;
    }

    /**
     * Get quality grade based on score
     */
    protected function getQualityGrade(float $score): string
    {
        if ($score >= 90) return 'A+';
        if ($score >= 85) return 'A';
        if ($score >= 80) return 'B+';
        if ($score >= 75) return 'B';
        if ($score >= 70) return 'C+';
        if ($score >= 65) return 'C';
        if ($score >= 60) return 'D';
        return 'F';
    }

    /**
     * Handle draft validation errors with actionable feedback
     */
    protected function handleDraftValidationErrors($draftResponse, $mappingReport, Product $product): \Illuminate\Http\JsonResponse
    {
        $errors = $draftResponse['errors'] ?? [];
        $actionableErrors = [];
        
        foreach ($errors as $error) {
            $field = $error['field'] ?? 'unknown';
            $message = $error['message'] ?? 'Unknown error';
            
            $actionableErrors[] = [
                'field' => $field,
                'error' => $message,
                'current_value' => $this->getCurrentFieldValue($field, $draftResponse['attributes'] ?? []),
                'suggestions' => $this->getErrorSuggestions($field, $message, $product),
                'fix_priority' => $this->getErrorPriority($field, $message)
            ];
        }
        
        // Sort by priority
        usort($actionableErrors, function($a, $b) {
            return $a['fix_priority'] <=> $b['fix_priority'];
        });
        
        return response()->json([
            'success' => false,
            'message' => 'Draft validation failed - please review and fix errors',
            'validation_errors' => $actionableErrors,
            'mapping_report' => $mappingReport,
            'quick_fixes' => $this->generateQuickFixes($actionableErrors, $product),
            'next_steps' => [
                'fix_and_retry' => 'Fix the identified issues and resubmit',
                'manual_review' => route('amazon.manual-review', ['product_id' => $product->id])
            ]
        ], 422);
    }

    /**
     * Get current field value from submission
     */
    protected function getCurrentFieldValue(string $field, array $attributes): mixed
    {
        return $attributes[$field] ?? null;
    }

    /**
     * Generate error-specific suggestions
     */
    protected function getErrorSuggestions(string $field, string $message, Product $product): array
    {
        $suggestions = [];
        
        if (str_contains(strtolower($message), 'required')) {
            $suggestions[] = "Field '{$field}' is required - ensure product data includes this information";
            $suggestions[] = "Consider adding default value based on product category";
        }
        
        if (str_contains(strtolower($message), 'length')) {
            $suggestions[] = "Check character length limits for field '{$field}'";
            $suggestions[] = "Consider shortening or expanding the content as needed";
        }
        
        if (str_contains(strtolower($message), 'format')) {
            $suggestions[] = "Verify the data format for field '{$field}' matches Amazon requirements";
            $suggestions[] = "Check if special characters or formatting is causing issues";
        }
        
        if (str_contains(strtolower($message), 'enum')) {
            $suggestions[] = "Field '{$field}' must be one of the allowed values";
            $suggestions[] = "Check schema for valid enum options";
        }
        
        return $suggestions;
    }

    /**
     * Assign error priority (1 = highest priority)
     */
    protected function getErrorPriority(string $field, string $message): int
    {
        // Critical required fields
        if (in_array($field, ['item_name', 'brand', 'product_description', 'list_price'])) {
            return 1;
        }
        
        // Required field errors
        if (str_contains(strtolower($message), 'required')) {
            return 2;
        }
        
        // Format errors
        if (str_contains(strtolower($message), 'format') || str_contains(strtolower($message), 'enum')) {
            return 3;
        }
        
        // Other validation errors
        return 4;
    }

    /**
     * Generate quick fix suggestions
     */
    protected function generateQuickFixes(array $errors, Product $product): array
    {
        $fixes = [];
        
        foreach (array_slice($errors, 0, 5) as $error) { // Top 5 priority errors
            $field = $error['field'];
            $message = $error['error'];
            
            if ($field === 'item_name' && str_contains($message, 'required')) {
                $fixes[] = [
                    'action' => 'Set default item name',
                    'field' => $field,
                    'suggested_value' => $product->name ?: "Quality {$product->category?->name} Product",
                    'auto_fixable' => true
                ];
            }
            
            if ($field === 'brand' && str_contains($message, 'required')) {
                $fixes[] = [
                    'action' => 'Set default brand',
                    'field' => $field,
                    'suggested_value' => $product->brand?->name ?: 'Generic',
                    'auto_fixable' => true
                ];
            }
            
            if (str_contains($message, 'length')) {
                $fixes[] = [
                    'action' => 'Adjust content length',
                    'field' => $field,
                    'suggested_value' => 'Truncate or expand content to meet requirements',
                    'auto_fixable' => false
                ];
            }
        }
        
        return $fixes;
    }

    /**
     * Apply quick fixes and resubmit
     */
    public function applyQuickFixes(Request $request)
    {
        try {
            $product = Product::findOrFail($request->product_id);
            $fixes = $request->input('fixes', []);
            
            // Apply the fixes to product data temporarily
            $fixedData = $this->applyFixesToProductData($product, $fixes);
            
            // Create a temporary product instance with fixed data
            $tempProduct = clone $product;
            foreach ($fixedData as $field => $value) {
                $tempProduct->setAttribute($field, $value);
            }
            
            // Retry the mapping and submission
            $productType = $this->amazonService->detectProductType($tempProduct->category->name);
            $schema = $this->amazonService->getProductSchema($productType);
            $mappedAttributes = $this->schemaHelper->mapToAmazonSchema($tempProduct, $schema);
            
            $draftResponse = $this->amazonService->putListingItem(
                $tempProduct->sku,
                $productType,
                $mappedAttributes,
                'DRAFT'
            );
            
            if ($draftResponse['status'] === 'success') {
                return response()->json([
                    'success' => true,
                    'message' => 'Quick fixes applied successfully - draft created',
                    'listing_id' => $draftResponse['listing_id'],
                    'applied_fixes' => $fixes
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Quick fixes applied but validation still failed',
                    'remaining_errors' => $draftResponse['errors'] ?? []
                ], 422);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to apply quick fixes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Apply fixes to product data
     */
    protected function applyFixesToProductData(Product $product, array $fixes): array
    {
        $fixedData = [];
        
        foreach ($fixes as $fix) {
            if ($fix['auto_fixable'] ?? false) {
                $field = $fix['field'];
                $value = $fix['suggested_value'];
                $fixedData[$field] = $value;
            }
        }
        
        return $fixedData;
    }


    
     /**
     * Get mapping analytics for optimization
     */
    public function getMappingAnalytics(Request $request)
    {
        try {
            $categoryFilter = $request->input('category');
            $products = Product::when($categoryFilter, function($query) use ($categoryFilter) {
                return $query->whereHas('category', function($q) use ($categoryFilter) {
                    $q->where('name', 'like', "%{$categoryFilter}%");
                });
            })->limit(100)->get();
            
            $analytics = [
                'overview' => [
                    'total_products_analyzed' => $products->count(),
                    'categories' => $products->pluck('category.name')->unique()->values()
                ],
                'field_mapping_success_rates' => [],
                'common_issues' => [],
                'optimization_opportunities' => []
            ];
            
            // Analyze mapping success rates
            $fieldStats = [];
            foreach ($products as $product) {
                try {
                    $productType = $this->amazonService->detectProductType($product->category->name ?? 'General');
                    $schema = $this->amazonService->getProductSchema($productType);
                    $mappedAttributes = $this->schemaHelper->mapToAmazonSchema($product, $schema);
                    
                    foreach ($schema['properties'] ?? [] as $field => $config) {
                        if (!isset($fieldStats[$field])) {
                            $fieldStats[$field] = ['total' => 0, 'mapped' => 0, 'required' => in_array($field, $schema['required'] ?? [])];
                        }
                        
                        $fieldStats[$field]['total']++;
                        if (isset($mappedAttributes[$field])) {
                            $fieldStats[$field]['mapped']++;
                        }
                    }
                } catch (\Exception $e) {
                    // Skip products that cause errors
                    continue;
                }
            }
            
            // Calculate success rates
            foreach ($fieldStats as $field => $stats) {
                $successRate = $stats['total'] > 0 ? ($stats['mapped'] / $stats['total']) * 100 : 0;
                $analytics['field_mapping_success_rates'][$field] = [
                    'success_rate' => round($successRate, 2),
                    'total_attempts' => $stats['total'],
                    'successful_mappings' => $stats['mapped'],
                    'required' => $stats['required']
                ];
            }
            
            // Identify common issues
            $lowSuccessFields = array_filter($analytics['field_mapping_success_rates'], function($stats) {
                return $stats['success_rate'] < 50 && $stats['required'];
            });
            
            foreach ($lowSuccessFields as $field => $stats) {
                $analytics['common_issues'][] = [
                    'field' => $field,
                    'issue' => 'Low mapping success rate for required field',
                    'success_rate' => $stats['success_rate'],
                    'impact' => 'High'
                ];
            }
            
            // Generate optimization opportunities
            $analytics['optimization_opportunities'] = $this->generateOptimizationOpportunities($analytics['field_mapping_success_rates']);
            
            return response()->json([
                'success' => true,
                'analytics' => $analytics
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate optimization opportunities based on analytics
     */
    protected function generateOptimizationOpportunities(array $fieldStats): array
    {
        $opportunities = [];
        
        foreach ($fieldStats as $field => $stats) {
            if ($stats['required'] && $stats['success_rate'] < 80) {
                $opportunities[] = [
                    'type' => 'improve_required_field_mapping',
                    'field' => $field,
                    'current_rate' => $stats['success_rate'],
                    'recommendation' => "Improve mapping for required field '{$field}' - currently only {$stats['success_rate']}% success rate",
                    'actions' => [
                        'Add more semantic mappings',
                        'Improve product data structure',
                        'Add category-specific fallbacks'
                    ]
                ];
            }
            
            if (!$stats['required'] && $stats['success_rate'] > 90 && $stats['total_attempts'] > 10) {
                $opportunities[] = [
                    'type' => 'leverage_high_success_field',
                    'field' => $field,
                    'current_rate' => $stats['success_rate'],
                    'recommendation' => "Field '{$field}' has high mapping success - consider making it part of standard product data",
                    'actions' => [
                        'Make field mandatory in product creation',
                        'Use as example for other field improvements'
                    ]
                ];
            }
        }
        
        return $opportunities;
    }

    /**
     * Export mapping configuration for reuse
     */
    public function exportMappingConfig(Request $request)
    {
        try {
            $productIds = $request->input('product_ids', []);
            $products = Product::whereIn('id', $productIds)->get();
            
            $configs = [];
            foreach ($products as $product) {
                try {
                    $productType = $this->amazonService->detectProductType($product->category->name);
                    $schema = $this->amazonService->getProductSchema($productType);
                    $matcher = new \App\Helpers\SmartFieldMatcher($product, $this->extractSchemaProperties($schema));
                    
                    $configs[] = $matcher->exportMappingConfiguration();
                } catch (\Exception $e) {
                    // Skip failed products
                    continue;
                }
            }
            
            return response()->json([
                'success' => true,
                'configurations' => $configs,
                'export_timestamp' => now(),
                'total_products' => count($configs)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export mapping configurations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test mapping for a product without creating listing
     */
    public function testMapping(Request $request)
    {
        try {
            $product = Product::findOrFail($request->product_id);
            
            // Get schema
            $productType = $this->amazonService->detectProductType($product->category->name);
            $schema = $this->amazonService->getProductSchema($productType);
            
            // Test mapping
            $mappedAttributes = $this->schemaHelper->mapToAmazonSchema($product, $schema);
            $mappingReport = $this->generateMappingReport($product, $schema, $mappedAttributes);
            
            return response()->json([
                'success' => true,
                'message' => 'Mapping test completed',
                'product_type' => $productType,
                'mapped_attributes' => $mappedAttributes,
                'mapping_report' => $mappingReport,
                'ready_for_listing' => $mappingReport['quality_score']['overall_score'] >= 70
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mapping test failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper method to extract schema properties
     */
    protected function extractSchemaProperties(array $schema): array
    {
        $properties = [];

        if (isset($schema['properties'])) {
            foreach ($schema['properties'] as $field => $config) {
                $properties[$field] = [
                    'type' => $config['type'] ?? 'string',
                    'required' => in_array($field, $schema['required'] ?? []),
                    'description' => $config['description'] ?? '',
                    'format' => $config['format'] ?? null,
                    'items' => $config['items'] ?? null,
                    'enum' => $config['enum'] ?? null,
                    'default' => $config['default'] ?? null,
                ];
            }
        }

        return $properties;
    }


}
