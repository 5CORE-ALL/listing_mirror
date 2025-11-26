<?php

namespace App\Helpers;

class JsonFormBuilder
{
    public static function buildForm(array $schema, array $data = [], string $parent = '', $index = null): string
    {
        $html = '';
        $languageDefault = 'en_US';
        $marketplaceDefault = env('SPAPI_LWA_MARKETPLACE_ID');

        $properties = $schema['properties'] ?? [];

        foreach ($properties as $field => $def) {
            if (in_array($field, ['marketplace_id', 'language_tag'])) {
                $marketplaceDefault = $schema['$defs']['marketplace_id']['default'] ?? env('SPAPI_LWA_MARKETPLACE_ID', 'xxx');
                $languageDefault = $schema['$defs']['language_tag']['default'] ?? 'en_US';
                $default = $field === 'marketplace_id' ? $marketplaceDefault : $languageDefault;
                
                $fieldName = $parent 
                    ? ($index !== null ? "{$parent}[{$index}][{$field}]" : "{$parent}[{$field}]") 
                    : $field;
                
                $html .= '<input type="hidden" 
                            name="' . $fieldName . '" 
                            value="' . htmlspecialchars($default) . '">';
                continue;
            }

            $fieldName = self::buildFieldName($parent, $index, $field);
            $fieldId = str_replace(['[', ']'], '_', $fieldName);
            $label = $def['title'] ?? ucfirst($field);
            $currentData = self::getNestedData($data, $field);

            // Handle enums → dropdown
            if (isset($def['enum'])) {
                $html .= self::buildSelectField($fieldName, $fieldId, $label, $def, $currentData);
            }
            // Handle object → recursion
            elseif (($def['type'] ?? '') === 'object') {
                $html .= self::buildObjectField($fieldName, $label, $def, $currentData);
            }
            // Handle array of objects → loop
            elseif (($def['type'] ?? '') === 'array' && ($def['items']['type'] ?? '') === 'object') {
                $html .= self::buildArrayField($fieldName, $label, $def, $currentData);
            }
            // Handle normal input
            else {
                $html .= self::buildInputField($fieldName, $fieldId, $label, $def, $currentData);
            }
        }

        return $html;
    }

    private static function buildFieldName(string $parent, $index, string $field): string
    {
        if (!$parent) {
            return $field;
        }
        
        return $index !== null 
            ? "{$parent}[{$index}][{$field}]" 
            : "{$parent}[{$field}]";
    }

    private static function getNestedData(array $data, string $field)
    {
        return $data[$field] ?? null;
    }

    private static function buildSelectField(string $name, string $id, string $label, array $def, $value): string
    {
        $html = '<div class="mb-3">';
        $html .= '<label for="' . $id . '">' . $label . '</label>';
        $html .= '<select name="' . $name . '" id="' . $id . '" class="form-control">';
       
        foreach ($def['enum'] as $idx => $option) {
            $enumName = $def['enumNames'][$idx] ?? $option;
            $optionValue = is_bool($option) ? ($option ? '1' : '0') : $option;
            $selected = (string)($value ?? '') === (string)$optionValue ? 'selected' : '';
            
            $html .= '<option value="' . $optionValue . '" ' . $selected . '>' . $enumName . '</option>';
        }

        $html .= '</select>';
        $html .= '</div>';
        
        return $html;
    }

    private static function buildObjectField(string $name, string $label, array $def, $data): string
    {
        $html = '<fieldset class="border p-2 mb-3">';
        $html .= '<legend>' . $label . '</legend>';
        $html .= self::buildForm($def, $data ?? [], $name);
        $html .= '</fieldset>';
        
        return $html;
    }

    private static function buildArrayField(string $name, string $label, array $def, $data): string
    {
        $html = '<fieldset class="border p-2 mb-3">';
        $html .= '<legend>' . $label . '</legend>';
        
        $items = $data ?? [[]];
        
        // Special handling for bullet_point (add empty items)
        if ($name === 'bullet_point') {
            while (count($items) < 5) {
                $items[] = [];
            }
        }
        
        foreach ($items as $i => $item) {
            $html .= self::buildForm($def['items'], $item, $name, $i);
        }

        $html .= '</fieldset>';
        
        return $html;
    }

    private static function buildInputField(string $name, string $id, string $label, array $def, $value): string
    {
        $placeholder = $def['description'] ?? $label;
        $min = $def['minimum'] ?? '';
        $max = $def['maximum'] ?? '';
        $type = 'text';
        
        // Determine input type based on format
        if (isset($def['format'])) {
            if ($def['format'] === 'date' || $def['format'] === 'date-time') {
                $type = 'date';
            }
        } elseif (isset($def['type']) && $def['type'] === 'number') {
            $type = 'number';
            $step = $def['multipleOf'] ?? 'any';
        }

        $html = '<div class="mb-3">';
        $html .= '<label for="' . $id . '">' . $label . '</label>';
        $html .= '<input type="' . $type . '" 
                        name="' . $name . '"
                        id="' . $id . '"
                        class="form-control"
                        placeholder="' . htmlspecialchars($placeholder) . '"';
        
        if ($type === 'number') {
            if ($min !== '') $html .= ' min="' . $min . '"';
            if ($max !== '') $html .= ' max="' . $max . '"';
            if (isset($step)) $html .= ' step="' . $step . '"';
        }
        
        $html .= ' value="' . htmlspecialchars($value ?? '') . '">';
        $html .= '</div>';
        
        return $html;
    }
}