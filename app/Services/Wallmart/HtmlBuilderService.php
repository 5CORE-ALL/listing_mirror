<?php
namespace App\Services\Wallmart;

class HtmlBuilderService
{
    protected int $arrayIndex = 0;

    /**
     * Build HTML for all fields
     */
    public function buildForm(array $fields, array $values = []): string
    {
        $html = '';
        
        foreach ($fields as $field) { $html .= $this->buildField($field, $values); }

        return $html;
    }

    /**
     * Build HTML for a single field
     */
    public function buildField(array $field, array $values = [], string $prefix = ''): string
    {
        $fieldName = $prefix ? "{$prefix}[{$field['name']}]" : $field['name'];
        $value = $this->getValue($field['path'], $values);

        switch ($field['field_type']) {
            case 'object':
                return $this->buildObjectField($field, $values, $prefix);
            
            case 'array':
                return $this->buildArrayField($field, $values, $prefix);
            
            case 'select':
                return $this->buildSelectField($field, $fieldName, $value);
            
            case 'textarea':
                return $this->buildTextareaField($field, $fieldName, $value);
            
            case 'number':
                return $this->buildNumberField($field, $fieldName, $value);
            
            case 'url':
                return $this->buildUrlField($field, $fieldName, $value);
            
            case 'datetime':
                return $this->buildDatetimeField($field, $fieldName, $value);
            
            default:
                return $this->buildTextField($field, $fieldName, $value);
        }
    }

    /**
     * Build object field (collapsible section)
     */
    protected function buildObjectField(array $field, array $values, string $prefix): string
    {
        $fieldName = $prefix ? "{$prefix}[{$field['name']}]" : $field['name'];
        $required = $field['required'] ? '<span class="text-red-500">*</span>' : '';
        
        $html = '<details class="border border-gray-300 rounded-lg mb-4" open>';
        $html .= '<summary class="cursor-pointer bg-blue-50 p-3 font-semibold text-gray-700 rounded-t-lg hover:bg-blue-100">';
        $html .= htmlspecialchars($field['title']) . ' ' . $required;
        $html .= '</summary>';
        $html .= '<div class="p-4 space-y-4">';
        
        if ($field['description']) {
            $html .= '<p class="text-sm text-gray-600 mb-3">' . htmlspecialchars($field['description']) . '</p>';
        }

        if (isset($field['children'])) {
            foreach ($field['children'] as $child) {
                $html .= $this->buildField($child, $values, $fieldName);
            }
        }

        $html .= '</div></details>';
        
        return $html;
    }

    /**
     * Build array field with add/remove functionality
     */
    protected function buildArrayField(array $field, array $values, string $prefix): string
    {
        $fieldName = $prefix ? "{$prefix}[{$field['name']}]" : $field['name'];
        $required = $field['required'] ? '<span class="text-red-500">*</span>' : '';
        $uniqueId = 'array_' . md5($fieldName);
        
        $html = '<div class="border border-gray-200 rounded-lg p-4 bg-gray-50 mb-4" data-array-container="' . $uniqueId . '">';
        $html .= '<div class="flex justify-between items-center mb-3">';
        $html .= '<label class="font-medium text-gray-700">' . htmlspecialchars($field['title']) . ' ' . $required . '</label>';
        $html .= '<button type="button" onclick="addArrayItem(\'' . $uniqueId . '\')" ';
        $html .= 'class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 text-sm">+ Add Item</button>';
        $html .= '</div>';
        
        if ($field['description']) {
            $html .= '<p class="text-sm text-gray-600 mb-3">' . htmlspecialchars($field['description']) . '</p>';
        }

        $html .= '<div id="' . $uniqueId . '_items" class="space-y-2">';
        $html .= '</div>';
        
        // Store template for this array
        $html .= '<script type="text/template" id="' . $uniqueId . '_template">';
        $html .= $this->buildArrayItemTemplate($field, $fieldName);
        $html .= '</script>';
        
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Build array item template
     */
    protected function buildArrayItemTemplate(array $field, string $fieldName): string
    {
        $html = '<div class="flex gap-2 items-start array-item">';
        
        if ($field['items_type'] === 'enum') {
            $html .= '<select name="' . $fieldName . '[{INDEX}]" class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm">';
            $html .= '<option value="">Select...</option>';
            foreach ($field['options'] as $option) {
                $html .= '<option value="' . htmlspecialchars($option) . '">' . htmlspecialchars($option) . '</option>';
            }
            $html .= '</select>';
        } elseif ($field['items_type'] === 'object' && isset($field['item_schema'])) {
            $html .= '<div class="flex-1 border border-gray-200 rounded p-3 bg-white">';
            foreach ($field['item_schema'] as $childField) {
                $itemFieldName = $fieldName . '[{INDEX}]';
                $html .= $this->buildField($childField, [], $itemFieldName);
            }
            $html .= '</div>';
        } else {
            $html .= '<input type="text" name="' . $fieldName . '[{INDEX}]" ';
            $html .= 'class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm" />';
        }
        
        $html .= '<button type="button" onclick="removeArrayItem(this)" ';
        $html .= 'class="px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600 text-sm">Remove</button>';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Build select field
     */
    protected function buildSelectField(array $field, string $fieldName, $value): string
    {
        $required = $field['required'] ? 'required' : '';
        $requiredLabel = $field['required'] ? '<span class="text-red-500">*</span>' : '';
        
        $html = '<div class="mb-4">';
        $html .= '<label class="block mb-2 font-medium text-gray-700">';
        $html .= htmlspecialchars($field['title']) . ' ' . $requiredLabel;
        $html .= '</label>';
        
        if ($field['description']) {
            $html .= '<p class="text-sm text-gray-600 mb-2">' . htmlspecialchars($field['description']) . '</p>';
        }
        
        $html .= '<select name="' . htmlspecialchars($fieldName) . '" ';
        $html .= 'class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" ';
        $html .= $required . '>';
        $html .= '<option value="">Select...</option>';
        
        foreach ($field['options'] as $option) {
            $selected = $value == $option ? 'selected' : '';
            $html .= '<option value="' . htmlspecialchars($option) . '" ' . $selected . '>';
            $html .= htmlspecialchars($option) . '</option>';
        }
        
        $html .= '</select></div>';
        
        return $html;
    }

    /**
     * Build textarea field
     */
    protected function buildTextareaField(array $field, string $fieldName, $value): string
    {
        $required = $field['required'] ? 'required' : '';
        $requiredLabel = $field['required'] ? '<span class="text-red-500">*</span>' : '';
        $maxLength = $field['max_length'] ? "maxlength=\"{$field['max_length']}\"" : '';
        $minLength = $field['min_length'] ? "minlength=\"{$field['min_length']}\"" : '';
        
        $html = '<div class="mb-4">';
        $html .= '<label class="block mb-2 font-medium text-gray-700">';
        $html .= htmlspecialchars($field['title']) . ' ' . $requiredLabel;
        $html .= '</label>';
        
        if ($field['description']) {
            $html .= '<p class="text-sm text-gray-600 mb-2">' . htmlspecialchars($field['description']) . '</p>';
        }
        
        $html .= '<textarea name="' . htmlspecialchars($fieldName) . '" ';
        $html .= 'class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" ';
        $html .= 'rows="3" ' . $required . ' ' . $maxLength . ' ' . $minLength . '>';
        $html .= htmlspecialchars($value ?? '');
        $html .= '</textarea>';
        
        if ($field['max_length']) {
            $html .= '<span class="text-xs text-gray-500">Max ' . $field['max_length'] . ' characters</span>';
        }
        
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Build number field
     */
    protected function buildNumberField(array $field, string $fieldName, $value): string
    {
        $required = $field['required'] ? 'required' : '';
        $requiredLabel = $field['required'] ? '<span class="text-red-500">*</span>' : '';
        $min = isset($field['minimum']) ? "min=\"{$field['minimum']}\"" : '';
        $max = isset($field['maximum']) ? "max=\"{$field['maximum']}\"" : '';
        $step = isset($field['multiple_of']) ? "step=\"{$field['multiple_of']}\"" : 'step="any"';
        
        $html = '<div class="mb-4">';
        $html .= '<label class="block mb-2 font-medium text-gray-700">';
        $html .= htmlspecialchars($field['title']) . ' ' . $requiredLabel;
        $html .= '</label>';
        
        if ($field['description']) {
            $html .= '<p class="text-sm text-gray-600 mb-2">' . htmlspecialchars($field['description']) . '</p>';
        }
        
        $html .= '<input type="number" name="' . htmlspecialchars($fieldName) . '" ';
        $html .= 'value="' . htmlspecialchars($value ?? '') . '" ';
        $html .= 'class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" ';
        $html .= $required . ' ' . $min . ' ' . $max . ' ' . $step . ' />';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Build URL field
     */
    protected function buildUrlField(array $field, string $fieldName, $value): string
    {
        $required = $field['required'] ? 'required' : '';
        $requiredLabel = $field['required'] ? '<span class="text-red-500">*</span>' : '';
        $maxLength = $field['max_length'] ? "maxlength=\"{$field['max_length']}\"" : '';
        
        $html = '<div class="mb-4">';
        $html .= '<label class="block mb-2 font-medium text-gray-700">';
        $html .= htmlspecialchars($field['title']) . ' ' . $requiredLabel;
        $html .= '</label>';
        
        if ($field['description']) {
            $html .= '<p class="text-sm text-gray-600 mb-2">' . htmlspecialchars($field['description']) . '</p>';
        }
        
        $html .= '<input type="url" name="' . htmlspecialchars($fieldName) . '" ';
        $html .= 'value="' . htmlspecialchars($value ?? '') . '" ';
        $html .= 'placeholder="https://example.com" ';
        $html .= 'class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" ';
        $html .= $required . ' ' . $maxLength . ' />';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Build datetime field
     */
    protected function buildDatetimeField(array $field, string $fieldName, $value): string
    {
        $required = $field['required'] ? 'required' : '';
        $requiredLabel = $field['required'] ? '<span class="text-red-500">*</span>' : '';
        
        $html = '<div class="mb-4">';
        $html .= '<label class="block mb-2 font-medium text-gray-700">';
        $html .= htmlspecialchars($field['title']) . ' ' . $requiredLabel;
        $html .= '</label>';
        
        if ($field['description']) {
            $html .= '<p class="text-sm text-gray-600 mb-2">' . htmlspecialchars($field['description']) . '</p>';
        }
        
        $html .= '<input type="datetime-local" name="' . htmlspecialchars($fieldName) . '" ';
        $html .= 'value="' . htmlspecialchars($value ?? '') . '" ';
        $html .= 'class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" ';
        $html .= $required . ' />';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Build text field
     */
    protected function buildTextField(array $field, string $fieldName, $value): string
    {
        $required = $field['required'] ? 'required' : '';
        $requiredLabel = $field['required'] ? '<span class="text-red-500">*</span>' : '';
        $maxLength = $field['max_length'] ? "maxlength=\"{$field['max_length']}\"" : '';
        $minLength = $field['min_length'] ? "minlength=\"{$field['min_length']}\"" : '';
        
        $html = '<div class="mb-4">';
        $html .= '<label class="block mb-2 font-medium text-gray-700">';
        $html .= htmlspecialchars($field['title']) . ' ' . $requiredLabel;
        $html .= '</label>';
        
        if ($field['description']) {
            $html .= '<p class="text-sm text-gray-600 mb-2">' . htmlspecialchars($field['description']) . '</p>';
        }
        
        $html .= '<input type="text" name="' . htmlspecialchars($fieldName) . '" ';
        $html .= 'value="' . htmlspecialchars($value ?? '') . '" ';
        $html .= 'class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500" ';
        $html .= $required . ' ' . $maxLength . ' ' . $minLength . ' />';
        $html .= '</div>';
        
        return $html;
    }

    /**
     * Get value from nested array by path
     */
    protected function getValue(string $path, array $values)
    {
        $keys = explode('.', $path);
        $current = $values;
        
        foreach ($keys as $key) {
            if (!isset($current[$key])) {
                return null;
            }
            $current = $current[$key];
        }
        
        return $current;
    }
}