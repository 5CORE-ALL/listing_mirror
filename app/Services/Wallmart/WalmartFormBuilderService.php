<?php 
namespace App\Services\Wallmart;

  
class WalmartFormBuilderService
{
    /**
     * Build form HTML from a schema section.
     *
     * @param array $schema The properties section of a schema object
     * @param array $required List of required field names at this level
     * @param string $prefix Dot/array notation prefix for input names
     * @param string $groupTitle Optional group title
     * @return string
     */
    public function buildGroup(array $schema, array $required = [], string $prefix = '', string $groupTitle = ''): string
    {
        $html = '';

        if ($groupTitle) {
            $html .= "<fieldset class='border p-3 mb-4'><legend class='fw-bold'>$groupTitle</legend>";
        }

        foreach ($schema as $key => $field) {
            $isRequired = in_array($key, $required);
            $name = $prefix ? "{$prefix}[{$key}]" : $key;
            $label = $field['title'] ?? ucfirst($key);
            $description = $field['description'] ?? '';

            $html .= "<div class='mb-3'>";

            // Label
            $html .= "<label class='form-label'>$label";
            if ($isRequired) {
                $html .= " <span class='text-danger'>*</span>";
            }
            $html .= "</label>";

            if ($description) {
                $html .= "<small class='form-text text-muted'>" . e($description) . "</small>";
            }

            // Handle field type
            if (isset($field['enum'])) {
                // Dropdown (string with enum)
                $html .= "<select name='" . e($name) . "' class='form-control'" . ($isRequired ? ' required' : '') . ">";
                foreach ($field['enum'] as $option) {
                    $html .= "<option value='" . e($option) . "'>" . e($option) . "</option>";
                }
                $html .= "</select>";
            } elseif ($field['type'] === 'array') {
                $html .= $this->buildArrayField($field, $name, $isRequired);
            } elseif ($field['type'] === 'object') {
                // Nested object → recurse
                $nestedRequired = $field['required'] ?? [];
                $html .= "<div class='ps-3 border-start'>";
                $html .= $this->buildGroup($field['properties'], $nestedRequired, $name);
                $html .= "</div>";
            } else {
                // Simple scalar field
                $html .= $this->buildScalarField($field, $name, $isRequired);
            }

            $html .= "</div>";
        }

        if ($groupTitle) {
            $html .= "</fieldset>";
        }

        return $html;
    }

    protected function buildScalarField(array $field, string $name, bool $isRequired): string
    {
        $type = 'text';
        $step = '';
        $extraAttrs = '';

        switch ($field['type']) {
            case 'number':
                $type = 'number';
                $step = ' step="any"';
                break;
            case 'integer':
                $type = 'number';
                $step = ' step="1"';
                break;
            case 'string':
                if (($field['format'] ?? null) === 'uri') {
                    $type = 'url';
                } elseif (($field['format'] ?? null) === 'date-time') {
                    $type = 'datetime-local';
                }
                break;
        }

        if ($isRequired) {
            $extraAttrs .= ' required';
        }

        return "<input type='$type' name='" . e($name) . "' class='form-control'$step$extraAttrs>";
    }

    protected function buildArrayField(array $field, string $name, bool $isRequired): string
    {
        $items = $field['items'] ?? null;
        $minItems = $field['minItems'] ?? 1;

        if (!$items) {
            // Fallback: textarea
            return "<textarea name='" . e($name) . "[]' class='form-control' rows='3' placeholder='One item per line'" . ($isRequired ? ' required' : '') . "></textarea>";
        }

        if (isset($items['enum'])) {
            // Array of enums → checkboxes
            $html = "<div>";
            foreach ($items['enum'] as $option) {
                $html .= "<div class='form-check'>";
                $html .= "<input class='form-check-input' type='checkbox' name='" . e($name) . "[]' value='" . e($option) . "'>";
                $html .= "<label class='form-check-label'>" . e($option) . "</label>";
                $html .= "</div>";
            }
            $html .= "</div>";
            return $html;
        }

        if ($items['type'] === 'object') {
            // Complex array (e.g., swatchImages, stateRestrictions)
            // Render first item + JS to add more (simplified: just show one for now)
            return $this->buildComplexArrayField($items, $name, $minItems);
        }

        // Array of strings → textarea (one per line)
        return "<textarea name='" . e($name) . "[]' class='form-control' rows='3' placeholder='Enter one item per line'" . ($isRequired ? ' required' : '') . "></textarea>";
    }

    protected function buildComplexArrayField(array $itemSchema, string $name, int $minItems): string
    {
        // For MVP: render one instance
        $html = "<div class='border p-2 mb-2'>";
        $html .= $this->buildGroup($itemSchema['properties'], $itemSchema['required'] ?? [], "{$name}[0]");
        $html .= "</div>";
        // In production: add "+ Add" button with JS clone
        return $html;
    }
}