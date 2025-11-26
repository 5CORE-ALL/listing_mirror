<?php

namespace App\Helpers;

use App\Models\Product;
use App\Helpers\SmartFieldMatcher;
use Illuminate\Support\Facades\Log;

class AmazonSchemaHelper
{
    protected $schema;
    protected $schemaProperties;
    protected $requiredFields;
    protected $defaultValues;
    protected $fieldEnums;
    
    /**
     * Map product to Amazon schema with full dynamic mapping
     */
    public function mapToAmazonSchema(Product $product, array $schema): array
    {
        try {
            $this->schema = $schema;
            $this->extractSchemaInformation($schema);
            $matcher = new SmartFieldMatcher($product, $this->schemaProperties);            
        }catch (\Exception $e) {
            Log::channel('amazon')->error('Schema mapping failed', [
                'product_id' => $product->id,
                'error' => $e->getMessage()
            ]);

             return $this->getEmergencyMinimalMapping($product);
        }
   }

   protected function extractSchemaInformation(array $schema): void
    {
        $this->schemaProperties = [];
        $this->requiredFields = $schema['required'] ?? [];
        $this->defaultValues = [];
        $this->fieldEnums = [];

        if (isset($schema['properties'])) {
            foreach ($schema['properties'] as $field => $config) {
                $this->schemaProperties[$field] = [
                    'type' => $config['type'] ?? 'string',
                    'required' => in_array($field, $this->requiredFields),
                    'description' => $config['description'] ?? '',
                    'format' => $config['format'] ?? null,
                    'items' => $config['items'] ?? null,
                    'enum' => $config['enum'] ?? null,
                    'default' => $config['default'] ?? null,
                    'examples' => $config['examples'] ?? [],
                    'minLength' => $config['minLength'] ?? null,
                    'maxLength' => $config['maxLength'] ?? null,
                    'minimum' => $config['minimum'] ?? null,
                    'maximum' => $config['maximum'] ?? null,
                ];
                
                // Store defaults and enums for quick access
                if (isset($config['default'])) {
                    $this->defaultValues[$field] = $config['default'];
                }
                
                if (isset($config['enum'])) {
                    $this->fieldEnums[$field] = $config['enum'];
                }
            }
        }
    }

}