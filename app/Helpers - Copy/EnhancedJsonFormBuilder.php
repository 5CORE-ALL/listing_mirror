<?php

namespace App\Helpers;

class EnhancedJsonFormBuilder
{
    private static $languageDefault = 'en_US';
    private static $marketplaceDefault;
    private static $definitions = [];

    public static function buildForm(array $schema, array $data = [], string $parent = '', $index = null): string
    {
        self::$marketplaceDefault = env('SPAPI_LWA_MARKETPLACE_ID');
        self::$definitions = $schema['$defs'] ?? [];
        
        $html = '';
        $properties = $schema['properties'] ?? [];

        foreach ($properties as $field => $def) {
            // Resolve references
            $def = self::resolveDefinition($def);
            
            if (self::isHiddenField($field)) {
                $html .= self::buildHiddenField($field, $parent, $index);
                continue;
            }

            $fieldName = self::buildFieldName($parent, $index, $field);
            $fieldId = self::sanitizeId($fieldName);
            $label = self::getFieldLabel($field, $def);
            $currentData = self::getNestedData($data, $field);

            $html .= self::buildFieldByType($fieldName, $fieldId, $label, $def, $currentData);
        }

        return $html;
    }

    private static function buildFieldByType(string $name, string $id, string $label, array $def, $data): string
    {
        // Handle conditional fields
        if (isset($def['oneOf'])) {
            return self::buildOneOfField($name, $id, $label, $def, $data);
        }

        // Handle enums
        if (isset($def['enum'])) {
            return self::buildSelectField($name, $id, $label, $def, $data);
        }

        // Handle objects
        if (self::isObjectType($def)) {
            return self::buildObjectField($name, $label, $def, $data);
        }

        // Handle arrays
        if (self::isArrayType($def)) {
            return self::buildArrayField($name, $label, $def, $data);
        }

        // Handle regular inputs
        return self::buildInputField($name, $id, $label, $def, $data);
    }

    private static function buildOneOfField(string $name, string $id, string $label, array $def, $data): string
    {
        $html = '<div class="mb-3 oneof-container">';
        $html .= '<label>' . $label . '</label>';
        
        // Create selector for oneOf options
        $selectorName = $name . '_selector';
        $html .= '<select name="' . $selectorName . '" class="form-control mb-2 oneof-selector" data-target="' . $id . '_options">';
        
        foreach ($def['oneOf'] as $i => $option) {
            $optionTitle = $option['title'] ?? "Option " . ($i + 1);
            $html .= '<option value="' . $i . '">' . $optionTitle . '</option>';
        }
        
        $html .= '</select>';
        
        // Create option containers
        $html .= '<div id="' . $id . '_options">';
        foreach ($def['oneOf'] as $i => $option) {
            $html .= '<div class="oneof-option" data-option="' . $i . '" style="display: ' . ($i === 0 ? 'block' : 'none') . ';">';
            $html .= self::buildForm($option, $data, $name);
            $html .= '</div>';
        }
        $html .= '</div>';
        
        $html .= '</div>';
        
        // Add JavaScript for oneOf handling
        $html .= self::getOneOfScript();
        
        return $html;
    }

    private static function buildArrayField(string $name, string $label, array $def, $data): string
    {
        $html = '<fieldset class="border p-2 mb-3 array-container">';
        $html .= '<legend>' . $label . '</legend>';
        
        $items = $data ?? [];
        $minItems = $def['minItems'] ?? 1;
        $maxItems = $def['maxItems'] ?? 10;
        
        // Ensure minimum items
        while (count($items) < $minItems) {
            $items[] = [];
        }
        
        // Special handling for specific fields
        if (in_array($name, ['bullet_point', 'search_terms'])) {
            while (count($items) < 5) {
                $items[] = [];
            }
        }
        
        $html .= '<div class="array-items" data-min="' . $minItems . '" data-max="' . $maxItems . '">';
        
        foreach ($items as $i => $item) {
            $html .= '<div class="array-item border-bottom pb-2 mb-2">';
            $html .= '<div class="d-flex justify-content-between">';
            $html .= '<h6>Item ' . ($i + 1) . '</h6>';
            if ($i >= $minItems) {
                $html .= '<button type="button" class="btn btn-sm btn-outline-danger remove-item">Remove</button>';
            }
            $html .= '</div>';
            $html .= self::buildForm($def['items'], $item, $name, $i);
            $html .= '</div>';
        }
        
        $html .= '</div>';
        
        if (count($items) < $maxItems) {
            $html .= '<button type="button" class="btn btn-sm btn-outline-primary add-item">Add Item</button>';
        }
        
        $html .= '</fieldset>';
        
        return $html;
    }

    private static function buildSelectField(string $name, string $id, string $label, array $def, $value): string
    {
        $isRequired = self::isRequiredField($name);
        $requiredAttr = $isRequired ? 'required' : '';
        
        $html = '<div class="mb-3">';
        $html .= '<label for="' . $id . '">' . $label . ($isRequired ? ' *' : '') . '</label>';
        
        if (isset($def['description'])) {
            $html .= '<small class="form-text text-muted">' . $def['description'] . '</small>';
        }
        
        $html .= '<select name="' . $name . '" id="' . $id . '" class="form-control" ' . $requiredAttr . '>';
        
        if (!$isRequired) {
            $html .= '<option value="">-- Select an option --</option>';
        }
        
        foreach ($def['enum'] as $idx => $option) {
            $enumName = $def['enumNames'][$idx] ?? $option;
            $optionValue = is_bool($option) ? ($option ? '1' : '0') : $option;
            $selected = (string)($value ?? '') === (string)$optionValue ? 'selected' : '';
            
            $html .= '<option value="' . htmlspecialchars($optionValue) . '" ' . $selected . '>' . 
                     htmlspecialchars($enumName) . '</option>';
        }

        $html .= '</select>';
        $html .= '</div>';
        
        return $html;
    }

    private static function buildInputField(string $name, string $id, string $label, array $def, $value): string
    {
        $isRequired = self::isRequiredField($name);
        $requiredAttr = $isRequired ? 'required' : '';
        
        $type = self::getInputType($def);
        $placeholder = $def['description'] ?? $label;
        
        $html = '<div class="mb-3">';
        $html .= '<label for="' . $id . '">' . $label . ($isRequired ? ' *' : '') . '</label>';
        
        if (isset($def['description']) && $def['description'] !== $placeholder) {
            $html .= '<small class="form-text text-muted">' . $def['description'] . '</small>';
        }
        
        if ($type === 'textarea') {
            $html .= '<textarea name="' . $name . '" id="' . $id . '" class="form-control" ' . 
                     'placeholder="' . htmlspecialchars($placeholder) . '" ' . $requiredAttr . '>' . 
                     htmlspecialchars($value ?? '') . '</textarea>';
        } else {
            $html .= '<input type="' . $type . '" name="' . $name . '" id="' . $id . '" class="form-control" ' .
                     'placeholder="' . htmlspecialchars($placeholder) . '" ' . $requiredAttr;
            
            // Add validation attributes
            if (isset($def['minimum'])) $html .= ' min="' . $def['minimum'] . '"';
            if (isset($def['maximum'])) $html .= ' max="' . $def['maximum'] . '"';
            if (isset($def['minLength'])) $html .= ' minlength="' . $def['minLength'] . '"';
            if (isset($def['maxLength'])) $html .= ' maxlength="' . $def['maxLength'] . '"';
            if (isset($def['pattern'])) $html .= ' pattern="' . htmlspecialchars($def['pattern']) . '"';
            
            $html .= ' value="' . htmlspecialchars($value ?? '') . '">';
        }
        
        $html .= '</div>';
        
        return $html;
    }

    // Helper methods
    private static function resolveDefinition(array $def): array
    {
        if (isset($def['$ref'])) {
            $refKey = str_replace('#/$defs/', '', $def['$ref']);
            return self::$definitions[$refKey] ?? $def;
        }
        return $def;
    }

    private static function isHiddenField(string $field): bool
    {
        return in_array($field, ['marketplace_id', 'language_tag']);
    }

    private static function buildHiddenField(string $field, string $parent, $index): string
    {
        $default = $field === 'marketplace_id' ? self::$marketplaceDefault : self::$languageDefault;
        $fieldName = self::buildFieldName($parent, $index, $field);
        
        return '<input type="hidden" name="' . $fieldName . '" value="' . htmlspecialchars($default) . '">';
    }

    private static function isObjectType(array $def): bool
    {
        return ($def['type'] ?? '') === 'object' && isset($def['properties']);
    }

    private static function isArrayType(array $def): bool
    {
        return ($def['type'] ?? '') === 'array';
    }

    private static function getInputType(array $def): string
    {
        if (isset($def['format'])) {
            switch ($def['format']) {
                case 'date':
                case 'date-time':
                    return 'date';
                case 'email':
                    return 'email';
                case 'uri':
                    return 'url';
            }
        }

        switch ($def['type'] ?? 'string') {
            case 'number':
                return 'number';
            case 'integer':
                return 'number';
            case 'boolean':
                return 'checkbox';
            default:
                // Check if it should be textarea based on maxLength
                if (isset($def['maxLength']) && $def['maxLength'] > 100) {
                    return 'textarea';
                }
                return 'text';
        }
    }

    private static function buildFieldName(string $parent, $index, string $field): string
    {
        if (!$parent) return $field;
        return $index !== null ? "{$parent}[{$index}][{$field}]" : "{$parent}[{$field}]";
    }

    private static function sanitizeId(string $fieldName): string
    {
        return str_replace(['[', ']', '.'], '_', $fieldName);
    }

    private static function getFieldLabel(string $field, array $def): string
    {
        return $def['title'] ?? ucwords(str_replace('_', ' ', $field));
    }

    private static function getNestedData(array $data, string $field)
    {
        return $data[$field] ?? null;
    }

    private static function isRequiredField(string $name): bool
    {
        // This would need to be enhanced to check the actual schema requirements
        // For now, return false as default
        return false;
    }

    private static function getOneOfScript(): string
    {
        return '
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".oneof-selector").forEach(function(selector) {
                selector.addEventListener("change", function() {
                    const target = document.getElementById(this.dataset.target);
                    target.querySelectorAll(".oneof-option").forEach(function(option, index) {
                        option.style.display = index == this.value ? "block" : "none";
                    }.bind(this));
                });
            });
        });
        </script>';
    }
}
