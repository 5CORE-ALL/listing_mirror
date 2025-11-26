<?php

namespace App\Services\Amazon;

class EnhancedSchemaProcessor
{
    private $schema;
    private $definitions;
    private $processedPaths = [];

    public function __construct(array $schema)
    {
        $this->schema = $schema;
        $this->definitions = $schema['$defs'] ?? $schema['definitions'] ?? [];
    }

    public function getAllRequiredFields(): array
    {
        return $this->extractRequiredFields($this->schema, '');
    }

    private function extractRequiredFields(array $schema, string $path): array
    {
        $requiredFields = [];
        $properties = $schema['properties'] ?? [];
        $required = $schema['required'] ?? [];

        foreach ($required as $field) {
            $fieldPath = $path ? "{$path}.{$field}" : $field;
            
            if (isset($properties[$field])) {
                $requiredFields[$fieldPath] = $properties[$field];
                
                // Handle nested objects
                if ($this->isObjectType($properties[$field])) {
                    $nestedRequired = $this->extractRequiredFields($properties[$field], $fieldPath);
                    $requiredFields = array_merge($requiredFields, $nestedRequired);
                }
                
                // Handle arrays with object items
                if ($this->isArrayOfObjects($properties[$field])) {
                    $itemSchema = $properties[$field]['items'];
                    $nestedRequired = $this->extractRequiredFields($itemSchema, "{$fieldPath}.items");
                    $requiredFields = array_merge($requiredFields, $nestedRequired);
                }
                
                // Handle $ref references
                if (isset($properties[$field]['$ref'])) {
                    $refSchema = $this->resolveReference($properties[$field]['$ref']);
                    if ($refSchema) {
                        $nestedRequired = $this->extractRequiredFields($refSchema, $fieldPath);
                        $requiredFields = array_merge($requiredFields, $nestedRequired);
                    }
                }
            }
        }

        return $requiredFields;
    }

    public function buildPayload(array $requiredFields): array
    {
        $payload = [];
        
        foreach ($requiredFields as $path => $definition) {
            $this->setNestedValue($payload, $path, $this->getDefaultValue($definition));
        }
        
        return $payload;
    }

    private function setNestedValue(array &$array, string $path, $value): void
    {
        $keys = explode('.', $path);
        $current = &$array;
        
        foreach ($keys as $i => $key) {
            if ($key === 'items') {
                // Handle array items
                if (!isset($current[0])) {
                    $current[0] = [];
                }
                $current = &$current[0];
            } else {
                if ($i === count($keys) - 1) {
                    $current[$key] = $value;
                } else {
                    if (!isset($current[$key])) {
                        $current[$key] = [];
                    }
                    $current = &$current[$key];
                }
            }
        }
    }

    private function getDefaultValue(array $definition)
    {
        if (isset($definition['default'])) {
            return $definition['default'];
        }
        
        if (isset($definition['enum'])) {
            return $definition['enum'][0];
        }
        
        switch ($definition['type'] ?? 'string') {
            case 'string':
                return '';
            case 'number':
            case 'integer':
                return 0;
            case 'boolean':
                return false;
            case 'array':
                return [];
            case 'object':
                return [];
            default:
                return null;
        }
    }

    public function extractFieldsFromIssues(array $issues): array
    {
        $fields = [];
        $allProperties = $this->schema['properties'] ?? [];
        
        $attributes = collect($issues['issues'] ?? [])
            ->flatMap(fn($issue) => $issue['attributeNames'] ?? [])
            ->unique()
            ->values();

        foreach ($attributes as $attribute) {
            if (isset($allProperties[$attribute])) {
                $fields[$attribute] = $allProperties[$attribute];
            }
        }

        return $fields;
    }

    public function buildProcessedSchema(array $requiredFields): array
    {
        return [
            'type' => $this->schema['type'] ?? 'object',
            'required' => array_keys($requiredFields),
            'properties' => $requiredFields,
            '$schema' => $this->schema['$schema'] ?? null,
            'title' => $this->schema['title'] ?? null,
            'description' => $this->schema['description'] ?? null,
            '$defs' => $this->definitions
        ];
    }

    private function isObjectType(array $definition): bool
    {
        return ($definition['type'] ?? '') === 'object' && isset($definition['properties']);
    }

    private function isArrayOfObjects(array $definition): bool
    {
        return ($definition['type'] ?? '') === 'array' && 
               isset($definition['items']['type']) && 
               $definition['items']['type'] === 'object';
    }

    private function resolveReference(string $ref): ?array
    {
        if (in_array($ref, $this->processedPaths)) {
            return null; // Avoid circular references
        }
        
        $this->processedPaths[] = $ref;
        
        // Handle $defs references
        if (strpos($ref, '#/$defs/') === 0) {
            $defName = str_replace('#/$defs/', '', $ref);
            return $this->definitions[$defName] ?? null;
        }
        
        // Handle definitions references
        if (strpos($ref, '#/definitions/') === 0) {
            $defName = str_replace('#/definitions/', '', $ref);
            return $this->definitions[$defName] ?? null;
        }
        
        return null;
    }
}
