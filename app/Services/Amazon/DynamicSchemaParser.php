<?php

namespace App\Services\Amazon;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DynamicSchemaParser
{
    private array $schema;
    private array $extractedFields = [];
    private array $validationRules = [];
    private array $formComponents = [];
    private array $fieldMetadata = [];

    public function __construct(array $schema)
    {
        $this->schema = $schema;
    }

    /**
     * Main method to parse the entire schema
     */
    public function parseSchema(): array
    {
        $this->extractFields($this->schema);
        $this->generateValidationRules();
        $this->generateFormComponents();

        return [
            'fields' => $this->extractedFields,
            'validation_rules' => $this->validationRules,
            'form_components' => $this->formComponents,
            'metadata' => $this->fieldMetadata
        ];
    }

    /**
     * Recursively extract fields from nested schema
     */
    private function extractFields(array $data, string $prefix = ''): void
    {
        foreach ($data as $key => $value) {
            $fieldPath = $prefix ? "{$prefix}.{$key}" : $key;
            
            if (is_array($value)) {
                if ($this->isFieldDefinition($value)) {
                    $this->processFieldDefinition($fieldPath, $value);
                } else {
                    // Continue recursion for nested objects
                    $this->extractFields($value, $fieldPath);
                }
            }
        }
    }

    /**
     * Check if array represents a field definition
     */
    private function isFieldDefinition(array $data): bool
    {
        return isset($data['type']) || 
               isset($data['items']) || 
               isset($data['properties']) ||
               isset($data['enum']);
    }

    /**
     * Process individual field definition
     */
    private function processFieldDefinition(string $fieldPath, array $definition): void
    {
        $fieldInfo = [
            'path' => $fieldPath,
            'type' => $definition['type'] ?? 'string',
            'title' => $definition['title'] ?? Str::title(str_replace(['_', '.'], ' ', $fieldPath)),
            'description' => $definition['description'] ?? '',
            'required' => false,
            'constraints' => [],
            'options' => [],
            'examples' => $definition['examples'] ?? [],
            'hidden' => $definition['hidden'] ?? false,
            'editable' => $definition['editable'] ?? true,
            'component_type' => 'text'
        ];

        // Handle array types
        if ($fieldInfo['type'] === 'array' && isset($definition['items'])) {
            $this->processArrayField($fieldPath, $definition, $fieldInfo);
        }

        // Handle object types with properties
        if ($fieldInfo['type'] === 'object' && isset($definition['properties'])) {
            $this->processObjectField($fieldPath, $definition, $fieldInfo);
        }

        // Extract constraints
        $this->extractConstraints($definition, $fieldInfo);

        // Extract enum options
        if (isset($definition['enum'])) {
            $fieldInfo['options'] = $this->formatEnumOptions($definition);
            $fieldInfo['component_type'] = 'select';
        }

        // Determine component type based on field characteristics
        $fieldInfo['component_type'] = $this->determineComponentType($definition, $fieldInfo);

        $this->extractedFields[] = $fieldInfo;
        $this->fieldMetadata[$fieldPath] = $fieldInfo;
    }

    /**
     * Process array field definitions
     */
    private function processArrayField(string $fieldPath, array $definition, array &$fieldInfo): void
    {
        $items = $definition['items'];
        
        $fieldInfo['min_items'] = $definition['minItems'] ?? 0;
        $fieldInfo['max_items'] = $definition['maxItems'] ?? null;
        $fieldInfo['min_unique_items'] = $definition['minUniqueItems'] ?? null;
        $fieldInfo['max_unique_items'] = $definition['maxUniqueItems'] ?? null;
        
        // Handle required fields in array items
        if (isset($items['required']) && is_array($items['required'])) {
            $fieldInfo['item_required_fields'] = $items['required'];
        }

        // Process array item properties
        if (isset($items['properties'])) {
            foreach ($items['properties'] as $propKey => $propDef) {
                $subFieldPath = "{$fieldPath}.*.{$propKey}";
                $this->processFieldDefinition($subFieldPath, $propDef);
            }
        }

        $fieldInfo['component_type'] = 'array';
    }

    /**
     * Process object field definitions
     */
    private function processObjectField(string $fieldPath, array $definition, array &$fieldInfo): void
    {
        if (isset($definition['required']) && is_array($definition['required'])) {
            $fieldInfo['required_subfields'] = $definition['required'];
        }

        // Process object properties
        foreach ($definition['properties'] as $propKey => $propDef) {
            $subFieldPath = "{$fieldPath}.{$propKey}";
            $this->processFieldDefinition($subFieldPath, $propDef);
        }

        $fieldInfo['component_type'] = 'object';
    }

    /**
     * Extract validation constraints from field definition
     */
    private function extractConstraints(array $definition, array &$fieldInfo): void
    {
        $constraints = [];

        // String constraints
        if (isset($definition['minLength'])) {
            $constraints['min_length'] = $definition['minLength'];
        }
        if (isset($definition['maxLength'])) {
            $constraints['max_length'] = $definition['maxLength'];
        }
        if (isset($definition['maxUtf8ByteLength'])) {
            $constraints['max_utf8_byte_length'] = $definition['maxUtf8ByteLength'];
        }

        // Numeric constraints
        if (isset($definition['minimum'])) {
            $constraints['minimum'] = $definition['minimum'];
        }
        if (isset($definition['maximum'])) {
            $constraints['maximum'] = $definition['maximum'];
        }
        if (isset($definition['exclusiveMinimum'])) {
            $constraints['exclusive_minimum'] = $definition['exclusiveMinimum'];
        }
        if (isset($definition['multipleOf'])) {
            $constraints['multiple_of'] = $definition['multipleOf'];
        }

        // Pattern constraints
        if (isset($definition['pattern'])) {
            $constraints['pattern'] = $definition['pattern'];
        }

        $fieldInfo['constraints'] = $constraints;
    }

    /**
     * Format enum options for dropdowns
     */
    private function formatEnumOptions(array $definition): array
    {
        $options = [];
        $enumValues = $definition['enum'] ?? [];
        $enumNames = $definition['enumNames'] ?? $enumValues;

        foreach ($enumValues as $index => $value) {
            $options[] = [
                'value' => $value,
                'label' => $enumNames[$index] ?? $value
            ];
        }

        return $options;
    }

    /**
     * Determine appropriate component type based on field definition
     */
    private function determineComponentType(array $definition, array $fieldInfo): string
    {
        // Already set component types
        if (in_array($fieldInfo['component_type'], ['select', 'array', 'object'])) {
            return $fieldInfo['component_type'];
        }

        // Type-based components
        switch ($fieldInfo['type']) {
            case 'boolean':
                return 'checkbox';
            case 'number':
                return 'number';
            case 'integer':
                return 'number';
            case 'array':
                return 'array';
            case 'object':
                return 'object';
        }

        // Content-based components
        if (isset($fieldInfo['constraints']['max_length']) && $fieldInfo['constraints']['max_length'] > 500) {
            return 'textarea';
        }

        if (strpos(strtolower($fieldInfo['title']), 'email') !== false) {
            return 'email';
        }

        if (strpos(strtolower($fieldInfo['title']), 'password') !== false) {
            return 'password';
        }

        if (strpos(strtolower($fieldInfo['title']), 'date') !== false) {
            return 'date';
        }

        return 'text';
    }

    /**
     * Generate Laravel validation rules
     */
    private function generateValidationRules(): void
    {
        foreach ($this->extractedFields as $field) {
            $rules = [];
            $fieldPath = str_replace('.*.', '.', $field['path']); // Handle array notation

            // Required validation
            if ($field['required']) {
                $rules[] = 'required';
            } else {
                $rules[] = 'nullable';
            }

            // Type validation
            switch ($field['type']) {
                case 'string':
                    $rules[] = 'string';
                    break;
                case 'number':
                    $rules[] = 'numeric';
                    break;
                case 'integer':
                    $rules[] = 'integer';
                    break;
                case 'boolean':
                    $rules[] = 'boolean';
                    break;
                case 'array':
                    $rules[] = 'array';
                    break;
            }

            // Constraint validation
            if (!empty($field['constraints'])) {
                $this->addConstraintRules($rules, $field['constraints']);
            }

            // Enum validation
            if (!empty($field['options'])) {
                $enumValues = array_column($field['options'], 'value');
                $rules[] = Rule::in($enumValues);
            }

            // Array-specific validation
            if ($field['type'] === 'array') {
                if (isset($field['min_items'])) {
                    $rules[] = "min:{$field['min_items']}";
                }
                if (isset($field['max_items'])) {
                    $rules[] = "max:{$field['max_items']}";
                }
            }

            $this->validationRules[$fieldPath] = $rules;
        }
    }

    /**
     * Add constraint-based validation rules
     */
    private function addConstraintRules(array &$rules, array $constraints): void
    {
        if (isset($constraints['min_length'])) {
            $rules[] = "min:{$constraints['min_length']}";
        }
        if (isset($constraints['max_length'])) {
            $rules[] = "max:{$constraints['max_length']}";
        }
        if (isset($constraints['minimum'])) {
            $rules[] = "min:{$constraints['minimum']}";
        }
        if (isset($constraints['maximum'])) {
            $rules[] = "max:{$constraints['maximum']}";
        }
        if (isset($constraints['pattern'])) {
            $rules[] = "regex:{$constraints['pattern']}";
        }
    }

    /**
     * Generate form components configuration
     */
    private function generateFormComponents(): void
    {
        foreach ($this->extractedFields as $field) {
            if ($field['hidden'] || !$field['editable']) {
                continue; // Skip hidden or non-editable fields
            }

            $component = [
                'name' => str_replace('.', '_', $field['path']),
                'path' => $field['path'],
                'type' => $field['component_type'],
                'label' => $field['title'],
                'description' => $field['description'],
                'placeholder' => $this->generatePlaceholder($field),
                'required' => $field['required'],
                'validation' => $this->validationRules[$field['path']] ?? [],
                'attributes' => $this->generateAttributes($field),
                'options' => $field['options'] ?? [],
                'examples' => $field['examples']
            ];

            // Add component-specific configurations
            $this->addComponentSpecificConfig($component, $field);

            $this->formComponents[] = $component;
        }
    }

    /**
     * Generate placeholder text for form fields
     */
    private function generatePlaceholder(array $field): string
    {
        if (!empty($field['examples'])) {
            return is_array($field['examples'][0]) ? json_encode($field['examples'][0]) : (string) $field['examples'][0];
        }

        return "Enter " . strtolower($field['title']);
    }

    /**
     * Generate HTML attributes based on field constraints
     */
    private function generateAttributes(array $field): array
    {
        $attributes = [];

        if (!empty($field['constraints'])) {
            $constraints = $field['constraints'];
            
            if (isset($constraints['min_length'])) {
                $attributes['minlength'] = $constraints['min_length'];
            }
            if (isset($constraints['max_length'])) {
                $attributes['maxlength'] = $constraints['max_length'];
            }
            if (isset($constraints['minimum'])) {
                $attributes['min'] = $constraints['minimum'];
            }
            if (isset($constraints['maximum'])) {
                $attributes['max'] = $constraints['maximum'];
            }
            if (isset($constraints['pattern'])) {
                $attributes['pattern'] = $constraints['pattern'];
            }
            if (isset($constraints['multiple_of'])) {
                $attributes['step'] = $constraints['multiple_of'];
            }
        }

        return $attributes;
    }

    /**
     * Add component-specific configuration
     */
    private function addComponentSpecificConfig(array &$component, array $field): void
    {
        switch ($field['component_type']) {
            case 'array':
                $component['min_items'] = $field['min_items'] ?? 1;
                $component['max_items'] = $field['max_items'] ?? 10;
                $component['item_template'] = $this->generateArrayItemTemplate($field);
                break;
                
            case 'object':
                $component['properties'] = $this->getObjectProperties($field['path']);
                break;
                
            case 'textarea':
                $component['rows'] = 4;
                break;
                
            case 'select':
                $component['multiple'] = false;
                if ($field['type'] === 'array') {
                    $component['multiple'] = true;
                }
                break;
        }
    }

    /**
     * Generate template for array items
     */
    private function generateArrayItemTemplate(array $field): array
    {
        $template = [];
        
        // Find child fields that belong to this array
        foreach ($this->extractedFields as $childField) {
            if (strpos($childField['path'], $field['path'] . '.') === 0) {
                $relativePath = str_replace($field['path'] . '.*.', '', $childField['path']);
                $template[$relativePath] = [
                    'type' => $childField['component_type'],
                    'label' => $childField['title'],
                    'required' => in_array($relativePath, $field['item_required_fields'] ?? [])
                ];
            }
        }
        
        return $template;
    }

    /**
     * Get object properties for a given field path
     */
    private function getObjectProperties(string $fieldPath): array
    {
        $properties = [];
        
        foreach ($this->extractedFields as $field) {
            if (strpos($field['path'], $fieldPath . '.') === 0 && 
                substr_count($field['path'], '.') === substr_count($fieldPath, '.') + 1) {
                $propertyName = str_replace($fieldPath . '.', '', $field['path']);
                $properties[$propertyName] = [
                    'type' => $field['component_type'],
                    'label' => $field['title'],
                    'required' => $field['required']
                ];
            }
        }
        
        return $properties;
    }

    /**
     * Get fields by section
     */
    public function getFieldsBySection(): array
    {
        $sections = [];
        
        foreach ($this->extractedFields as $field) {
            $pathParts = explode('.', $field['path']);
            $section = $pathParts[0];
            
            if (!isset($sections[$section])) {
                $sections[$section] = [];
            }
            
            $sections[$section][] = $field;
        }
        
        return $sections;
    }

    /**
     * Export configuration for frontend frameworks
     */
    public function exportForFrontend(string $format = 'json'): string
    {
        $config = [
            'schema_version' => '1.0',
            'sections' => $this->getFieldsBySection(),
            'validation_rules' => $this->validationRules,
            'form_components' => $this->formComponents,
            'metadata' => [
                'total_fields' => count($this->extractedFields),
                'sections' => array_keys($this->getFieldsBySection()),
                'generated_at' => now()->toISOString()
            ]
        ];

        switch ($format) {
            case 'json':
                return json_encode($config, JSON_PRETTY_PRINT);
            case 'yaml':
                return yaml_emit($config);
            default:
                return serialize($config);
        }
    }
}
