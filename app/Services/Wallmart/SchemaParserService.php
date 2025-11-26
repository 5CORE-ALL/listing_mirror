<?php
// ============================================
// 1. SCHEMA PARSER SERVICE (app/Services/SchemaParserService.php)
// ============================================
namespace App\Services\Wallmart;

class SchemaParserService
{
    protected array $schema;
    protected array $parsedFields = [];
    protected array $v1=[];
    protected array $v2=[];
    public function __construct(array $schema,$category)
    {
        $this->schema = $schema;
        $this->category = $category;
    }

    /**
     * Parse the entire schema and return field definitions
     */
    public function parseSchema(): array
    {
      $allVisible=$this->schema['schema']['properties']['MPItem']['items']['properties']['Visible']['properties'][$this->category];
    //   $allOrderable=$this->schema['schema']['properties']['MPItem']['items']['properties']['Orderable'];
      $a=$this->parseallVisible($allVisible);
      $b=$this->parseallOrderable($allVisible);
        // dd($b);
      return [$a,$b];
    }

// Main unified parsing method
private function parseProperties($data, $context = 'requiredvisible')
{
    $result = '';
    $required = $data['required'] ?? [];
    $properties = $data['properties'] ?? [];
    $exits = [
        'productName','productIdType','productId','sku','shortDescription','keyFeatures','brand','condition','mainImageUrl','productSecondaryImageURL','price','ShippingWeight',
        'productIdentifiers',
    ];
    // if($context=='recommended'){
    //     $exits=array_merge($exits,$this->v1);
    // }

    $groupFilters = [
        'requiredvisible' => "@group=Required for the item to be visible on Walmart website",
        'recommended' => "@group=Recommended to improve search and browse on Walmart website"
    ];

    foreach ($properties as $key => $item) {
        if (in_array($key, $exits)) continue;

        $requiredfield = in_array($key, $required);
        $title = $item['title'] ?? ucfirst($key);
        $description = $item['description'] ?? '';
        $examples = $item['examples'] ?? [];
        $exampleText = !empty($examples) ? htmlspecialchars(implode('; ', $examples)) : '';
        $field = '';

        // Field generation
        if ($item['type'] === 'string' && !isset($item['enum'])) {
            $field = $this->generateStringField($key, $item, $requiredfield, $title, $description, $exampleText, $context);
        } elseif (($item['type'] === 'integer' || $item['type'] === 'number') && !isset($item['enum'])) {
            $field = $this->generateNumberField($key, $item, $requiredfield, $title, $description, $exampleText, $context);
        }
         elseif ($item['type'] === 'array' && isset($item['items']['type']) &&
                  $item['items']['type']!= 'string' && !isset($item['items']['enum'])) {
            $field = $this->generateStringFieldArray($key, $item, $requiredfield, $title, $description, $examples, $context);
        }
        
        elseif ($item['type'] === 'array' && isset($item['items']['type']) &&
                  $item['items']['type'] === 'string' && !isset($item['items']['enum'])) {
            $field = $this->generateTextareaField($key, $item, $requiredfield, $title, $description, $examples, $context);
        }
        
       
        elseif (($item['type'] === 'string' && isset($item['enum'])) ||
                  ($item['type'] === 'array' && isset($item['items']['enum']))) {
            $field = $this->generateSelectField($key, $item, $requiredfield, $title, $description, $context);
        } elseif ($item['type'] === 'object' && isset($item['properties'])) {
            $field = $this->handleNestedObject($key, $item, $requiredfield, $title, $description, $context, $result);
        } elseif ($item['type'] === 'array' && isset($item['items']['type']) &&
                  $item['items']['type'] === 'object') {
            $itemProps = $item['items']['properties'] ?? [];
            if (isset($itemProps['measure']) && isset($itemProps['unit'])) {
                $field = $this->generateArrayMeasureUnitField($key, $item, $requiredfield, $title, $description, $context);
            }
        }

        // Group filtering
        $comment = $item['comments'] ?? '';
        $groupMatch = $comment === $groupFilters[$context];

        if ($groupMatch) {
            if ($context === 'requiredvisible') {
                if (!in_array($key, $this->v1)) {
                    $this->v1[] = $key;
                }
                $result .= $field;
            } elseif ($context === 'recommended') {
                if (!in_array($key, $this->v1) && !in_array($key, $this->v2)) {
                    $this->v2[] = $key;
                    $result .= $field;
                }
            }
        }
    }

    return $result;
}



private function parseProperties1($data, $context = 'requiredvisible')
{
    $result = '';
    $required = $data['required'] ?? [];
    $properties = $data['properties'] ?? [];
    $exits = [
        'productName','productIdType','productId','sku','shortDescription','keyFeatures','brand','condition','mainImageUrl','productSecondaryImageURL','price','ShippingWeight',
        'productIdentifiers',
        ];

    // Define group filters per context
    $groupFilters = [
        'requiredvisible' => "@group=Required for the item to be visible on Walmart website",
        'recommended' => "@group=Recommended to improve search and browse on Walmart website"
    ];

    foreach ($properties as $key => $item) {
        if (in_array($key, $exits)) continue;  
        $requiredfield = in_array($key, $required);
        $title = $item['title'] ?? ucfirst($key);
        $description = $item['description'] ?? '';
        $examples = $item['examples'] ?? [];
        $exampleText = !empty($examples) ? htmlspecialchars(implode('; ', $examples)) : '';
        $field = '';

        // Type: string with constraints
        if ($item['type'] === 'string' && !isset($item['enum'])) {
            $field = $this->generateStringField($key, $item, $requiredfield, $title, $description, $exampleText, $context);
        }
        // Type: integer/number with constraints
        elseif (($item['type'] === 'integer' || $item['type'] === 'number') && !isset($item['enum'])) {
            $field = $this->generateNumberField($key, $item, $requiredfield, $title, $description, $exampleText, $context);
        }
        // Type: array of strings with no enum
        elseif ($item['type'] === 'array' && isset($item['items']['type']) && 
                $item['items']['type'] === 'string' && !isset($item['items']['enum'])) {
            $field = $this->generateTextareaField($key, $item, $requiredfield, $title, $description, $examples, $context);
        }
        // Type: string or array with enum
        elseif (($item['type'] === 'string' && isset($item['enum'])) ||
                ($item['type'] === 'array' && isset($item['items']['enum']))) {
            $field = $this->generateSelectField($key, $item, $requiredfield, $title, $description, $context);
        }
        // Nested object with measure/unit pattern
        elseif ($item['type'] === 'object' && isset($item['properties'])) {
            $field = $this->handleNestedObject($key, $item, $requiredfield, $title, $description, $context, $result);
        }
        // Array of objects with measure/unit
        elseif ($item['type'] === 'array' && isset($item['items']['type']) && 
                $item['items']['type'] === 'object') {
            $itemProps = $item['items']['properties'] ?? [];
            if (isset($itemProps['measure']) && isset($itemProps['unit'])) {
                $field = $this->generateArrayMeasureUnitField($key, $item, $requiredfield, $title, $description, $context);
            }
        }

        // Group assignment for top-level fields
        $comment = $item['comments'] ?? '';
        if ($context === 'recommended') {
            if (strpos($comment, '@group=') !== false) {
                $result .= $field;                
            }
        } else {
          
            if ($comment === $groupFilters[$context]) {                                    
                if($context==='requiredvisible'){ $this->v1[]=$key;$result .= $field;}
                else if($context==='recommended' && in_array($key, $this->v1)==false){
                    $this->v2[] = $key;
                    $result .= $field;
                }
                
                // $this->v1[$context] = $key;
            }
        }
    }
    // dd($result);
    // dd($this->v1);
    return $result;
}

// Public methods
protected function parseallVisible($allVisible)
{
    return $this->parseProperties($allVisible, 'requiredvisible');
}

protected function parseallOrderable($allOrderable)
{
    return $this->parseProperties($allOrderable, 'recommended');
}

// Helper methods
private function generateStringField($key, $item, $required, $title, $description, $exampleText, $context)
{
    $minLength = $item['minLength'] ?? '';
    $maxLength = $item['maxLength'] ?? '';
    $nameAttr = $this->getFieldName($key, $context);

    return "<div class='form-group row'>
        <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
        ($required ? "<span class='text-danger'>*</span>" : "") . "
        <span class='text-soft-dark' style='cursor:pointer;' title='$description'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
        </label>
        <div class='col-xxl-9'>
            <input type='text' class='form-control' name='$nameAttr' id='$key'
                minlength='$minLength' maxlength='$maxLength' " . ($required ? "required" : "") . "
                placeholder='$exampleText'>
                </div>
                </div>";
                // <small class='text-muted fs-12'>$description</small>
}


private function generateStringFieldArray($key, $item, $required, $title, $description, $exampleText, $context)
{
    $minLength = $item['minLength'] ?? '';
    $maxLength = $item['maxLength'] ?? '';
    $nameAttr = $this->getFieldName($key, $context,true);
    
    //  dd("<div class='form-group row'>
    //     <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
    //     ($required ? "<span class='text-danger'>*</span>" : "") . "</label>
    //     <div class='col-xxl-9'>
    //         <input type='text' class='form-control' name='".$nameAttr."' id='$key'
    //             minlength='$minLength' maxlength='$maxLength' " . ($required ? "required" : "") . "
    //             placeholder=''>
    //         <small class='text-muted fs-12'>$description</small>
    //     </div>
    // </div>");
    
    return "<div class='form-group row'>
        <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
        ($required ? "<span class='text-danger'>*</span>" : "") . "
        <span class='text-soft-dark' style='cursor:pointer;' title='$description'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
        </label>
        <div class='col-xxl-9'>
            <input type='text' class='form-control' name='$nameAttr' id='$key'
                minlength='$minLength' maxlength='$maxLength' " . ($required ? "required" : "") . "
                placeholder=''>
                </div>
                </div>";
                // <small class='text-muted fs-12'>$description</small>
}

private function generateNumberField($key, $item, $required, $title, $description, $exampleText, $context)
{
    $min = $item['minimum'] ?? '';
    $max = $item['maximum'] ?? '';
    $step = $item['multipleOf'] ?? '';
    $nameAttr = $this->getFieldName($key, $context);

    return "<div class='form-group row'>
        <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
        ($required ? "<span class='text-danger'>*</span>" : "") . "
        <span class='text-soft-dark' style='cursor:pointer;' title='$description'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
        </label>
        <div class='col-xxl-9'>
            <input type='number' class='form-control' name='$nameAttr' id='$key'
                " . ($min !== '' ? "min='$min'" : "") . "
                " . ($max !== '' ? "max='$max'" : "") . "
                " . ($step ? "step='$step'" : "") . "
                " . ($required ? "required" : "") . "
                placeholder='$exampleText'>
                </div>
                </div>";
                // <small class='text-muted fs-12'>$description</small>
}

private function generateTextareaField($key, $item, $required, $title, $description, $examples, $context)
{
    $minItems = $item['minItems'] ?? 1;
    $maxLength = $item['items']['maxLength'] ?? '';
    $exampleText = !empty($examples) ? htmlspecialchars(implode("\n", $examples)) : '';
    $nameAttr = $this->getFieldName($key, $context) . '[]';

    return "<div class='form-group row'>
        <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
        ($required ? "<span class='text-danger'>*</span>" : "") . "
        <span class='text-soft-dark' style='cursor:pointer;' title='$description'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
        </label>
        <div class='col-xxl-9'>
            <textarea class='form-control' name='$nameAttr'
                rows='$minItems' maxlength='$maxLength' " . ($required ? "required" : "") . "
                placeholder='Enter each item on a new line'></textarea>
                </div>
                </div>";
                // <small class='text-muted fs-12'>$description</small>
}

private function generateSelectField($key, $item, $required, $title, $description, $context)
{
    $typeSuffix = $item['type'] === 'array' ? '[]' : '';
    $enumValues = $item['enum'] ?? $item['items']['enum'] ?? [];
    $options = '<option value="">Select</option>';
    foreach ($enumValues as $option) {
        $options .= "<option value=\"$option\">$option</option>";
    }
    $multiple = $item['type'] === 'array' ? 'multiple' : '';
    $nameAttr = $this->getFieldName($key, $context) . $typeSuffix;

    return "<div class='form-group row'>
        <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
        ($required ? "<span class='text-danger'>*</span>" : "") . "
        <span class='text-soft-dark' style='cursor:pointer;' title='$description'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
        </label>
        <div class='col-xxl-9'>
            <select class='form-control aiz-selectpicker' name='$nameAttr' $multiple data-live-search='true' " . ($required ? "required" : "") . ">
                $options
            </select>
            </div>
            </div>";
            // <small class='text-muted fs-12'>$description</small>
}

private function handleNestedObject($key, $item, $required, $title, $description, $context, &$result)
{
    $properties = $item['properties'];
    
    // Standard measure/unit
    if (isset($properties['measure']) && isset($properties['unit'])) {
        return $this->generateMeasureUnitField($key, $item, $required, $title, $description, $context);
    }
    // netContent pattern
    elseif (isset($properties['productNetContentMeasure']) && isset($properties['productNetContentUnit'])) {
        return $this->generateNetContentField($key, $item, $required, $title, $description, $context);
    }
    // Other nested objects
    else {
        $this->processNestedProperties($key, $item, $context, $result);
        return '';
    }
}

private function processNestedProperties($parentKey, $item, $context, &$result)
{
    $groupFilter = $context === 'requiredvisible' 
        ? "@group=Required for the item to be visible on Walmart website"
        : "@group=Recommended to improve search and browse on Walmart website";

    foreach ($item['properties'] as $subKey => $property) {
        $subRequired = in_array($subKey, $item['required'] ?? []);
        $subTitle = $property['title'] ?? ucfirst($subKey);
        $subDescription = $property['description'] ?? '';
        $subExamples = $property['examples'] ?? [];
        $subExampleText = !empty($subExamples) ? htmlspecialchars(implode('; ', $subExamples)) : '';
        $type = $property['type'] ?? 'string';
        $subField = '';
        $nameAttr = $this->getFieldName("$parentKey][$subKey", $context);

        // string, number, or integer input
        if (($type === 'string' || $type === 'number' || $type === 'integer') && !isset($property['enum'])) {
            $minLength = $property['minLength'] ?? '';
            $maxLength = $property['maxLength'] ?? '';
            $inputType = $type === 'string' ? 'text' : 'number';

            $subField = "<div class='form-group row'>
                <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$subTitle" .
                ($subRequired ? "<span class='text-danger'>*</span>" : "") . "
                <span class='text-soft-dark' style='cursor:pointer;' title='$subDescription'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
                </label>
                <div class='col-xxl-9'>
                    <input type='$inputType' class='form-control' name='$nameAttr'
                        minlength='$minLength' maxlength='$maxLength' " . ($subRequired ? "required" : "") . "
                        placeholder='$subExampleText'>
                        </div>
                        </div>";
                        // <small class='text-muted fs-12'>$subDescription</small>
        }
        // enum dropdown
        elseif (isset($property['enum'])) {
            $options = '<option value="">Select</option>';
            foreach ($property['enum'] as $option) {
                $options .= "<option value=\"$option\">$option</option>";
            }

            $subField = "<div class='form-group row'>
                <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$subTitle" .
                ($subRequired ? "<span class='text-danger'>*</span>" : "") . "
                <span class='text-soft-dark' style='cursor:pointer;' title='$subDescription'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
                </label>
                <div class='col-xxl-9'>
                    <select class='form-control aiz-selectpicker' name='$nameAttr' data-live-search='true' " . ($subRequired ? "required" : "") . ">
                        $options
                    </select>
                    </div>
                    </div>";
                    // <small class='text-muted fs-12'>$subDescription</small>
        }

        $comment = $property['comments'] ?? '';
        // if ($context === 'Orderable') {
        //     if (strpos($comment, '@group=') !== false) {
        //         $result .= $subField;
        //     }
        // } else {
        //     if ($comment === $groupFilter) {
        //         $result .= $subField;
        //     }
        // }
        if ($context === 'recommended') {
            if (strpos($comment, '@group=') !== false) {
                $result .= $field;                
            }
        } else {
          
            if ($comment === $groupFilter) {                                    
                if($context==='requiredvisible'){ $this->v1[]=$key;$result .= $field;}
                else if($context==='recommended' && in_array($key, $this->v1)==false){
                    $this->v2[] = $key;
                    $result .= $field;
                }
                
                // $this->v1[$context] = $key;
            }
        }
    }
}

private function generateNetContentField($key, $item, $required, $title, $description, $context)
{
    $properties = $item['properties'];
    $measureProp = $properties['productNetContentMeasure'];
    $unitProp = $properties['productNetContentUnit'];
    $nestedRequired = $item['required'] ?? [];
    
    $measureRequired = in_array('productNetContentMeasure', $nestedRequired);
    $unitRequired = in_array('productNetContentUnit', $nestedRequired);
    $anyRequired = $measureRequired || $unitRequired || $required;
    
    $measureType = $measureProp['type'] ?? 'text';
    $min = $measureProp['minimum'] ?? '';
    $max = $measureProp['maximum'] ?? '';
    $step = $measureProp['multipleOf'] ?? '';
    
    $unitOptions = '<option value="">Select</option>';
    if (isset($unitProp['enum'])) {
        foreach ($unitProp['enum'] as $option) {
            $unitOptions .= "<option value=\"$option\">$option</option>";
        }
    }
    
    $namePrefix = $this->getFieldName($key, $context);
    
    return "<div class='form-group row'>
        <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
        ($anyRequired ? "<span class='text-danger'>*</span>" : "") . "
        <span class='text-soft-dark' style='cursor:pointer;' title='$description'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
        </label>
        <div class='col-xxl-9'>
            <div class='row'>
                <div class='col-xxl-9 pl-0'>
                    <input type='$measureType' class='form-control' 
                        name='{$namePrefix}[productNetContentMeasure]' 
                        " . ($step ? "step='$step'" : "") . "
                        " . ($min !== '' ? "min='$min'" : "") . "
                        " . ($max !== '' ? "max='$max'" : "") . "
                        " . ($measureRequired ? "required" : "") . "
                        placeholder='" . ($measureProp['examples'][0] ?? '') . "'>
                </div>
                <div class='col-xxl-3 pr-0'>
                    <select class='form-control aiz-selectpicker' 
                        name='{$namePrefix}[productNetContentUnit]' 
                        " . ($unitRequired ? "required" : "") . ">
                        $unitOptions
                    </select>
                </div>
            </div>
            </div>
            </div>";
            // <small class='text-muted fs-12'>$description</small>
}

private function getFieldName($key, $context,$isarray=false)
{
    return $isarray==false?"MPItem[0][Visible][{$this->category}][$key]":"MPItem[0][Visible][{$this->category}][$key][]";
    // return $context === 'Visible' 
    //     ? "MPItem[0][Visible][{$this->category}][$key]"
    //     : "MPItem[0][Orderable][$key]";
}


// Helper method for standard measure/unit fields
private function generateMeasureUnitField($key, $visible, $requiredfield, $title, $description, $context = 'Visible')
{
    $properties = $visible['properties'];
    $measureProp = $properties['measure'];
    $unitProp = $properties['unit'];
    $nestedRequired = $visible['required'] ?? [];
    
    $measureRequired = in_array('measure', $nestedRequired);
    $unitRequired = in_array('unit', $nestedRequired);
    $anyRequired = $measureRequired || $unitRequired || $requiredfield;
    
    $measureType = $measureProp['type'] ?? 'text';
    $min = $measureProp['minimum'] ?? '';
    $max = $measureProp['maximum'] ?? '';
    $step = $measureProp['multipleOf'] ?? '';
    
    $unitOptions = '<option value="">Select</option>';
    if (isset($unitProp['enum'])) {
        foreach ($unitProp['enum'] as $option) {
            $unitOptions .= "<option value=\"$option\">$option</option>";
        }
    }
    

    $namePrefix = $context === 'Visible' 
        ? "MPItem[0][Visible][{$this->category}][$key]" 
        : "MPItem[0][Visible][{$this->category}][$key]";
    // $namePrefix = $context === 'Visible' 
    //     ? "MPItem[0][requiredvisible][{$this->category}][$key]" 
    //     : "MPItem[0][Visible][$key]";
    
    return "<div class='form-group row'>
        <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
        ($anyRequired ? "<span class='text-danger'>*</span>" : "") . "
        <span class='text-soft-dark' style='cursor:pointer;' title='$description'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
        </label>
        <div class='col-xxl-9'>
            <div class='row'>
                <div class='col-xxl-9 pl-0'>
                    <input type='$measureType' class='form-control' 
                        name='{$namePrefix}[measure]' 
                        " . ($step ? "step='$step'" : "") . "
                        " . ($min !== '' ? "min='$min'" : "") . "
                        " . ($max !== '' ? "max='$max'" : "") . "
                        " . ($measureRequired ? "required" : "") . "
                        placeholder='" . ($measureProp['examples'][0] ?? '') . "'>
                </div>
                <div class='col-xxl-3 pr-0'>
                    <select class='form-control aiz-selectpicker' 
                        name='{$namePrefix}[unit]' 
                        " . ($unitRequired ? "required" : "") . ">
                        $unitOptions
                    </select>
                </div>
            </div>
            </div>
            </div>";
            // <small class='text-muted fs-12'>$description</small>
}

// Helper method for array measure/unit fields (like volts)
private function generateArrayMeasureUnitField($key, $visible, $requiredfield, $title, $description, $context = 'Visible')
{
    $itemProps = $visible['items']['properties'];
    $measureProp = $itemProps['measure'];
    $unitProp = $itemProps['unit'];
    $itemRequired = $visible['items']['required'] ?? [];
    
    $measureRequired = in_array('measure', $itemRequired);
    $unitRequired = in_array('unit', $itemRequired);
    
    $measureType = $measureProp['type'] ?? 'text';
    $min = $measureProp['minimum'] ?? '';
    $max = $measureProp['maximum'] ?? '';
    $step = $measureProp['multipleOf'] ?? '';
    
    $unitOptions = '<option value="">Select</option>';
    if (isset($unitProp['enum'])) {
        foreach ($unitProp['enum'] as $option) {
            $unitOptions .= "<option value=\"$option\">$option</option>";
        }
    }
    
    // $namePrefix = $context === 'Visible' 
    //     ? "MPItem[0][Visible][{$this->category}][$key][0]" 
    //     : "MPItem[0][Orderable][$key][0]";
    $namePrefix = $context === 'requiredvisible' 
        ? "MPItem[0][Visible][{$this->category}][$key][0]" 
        : "MPItem[0][Visible][{$this->category}][$key][0]";
    
    return "<div class='form-group row'>
        <label class='col-xxl-3 col-from-label fs-13 font-weight-bold' style='color:#002f36;'>$title" .
        ($requiredfield ? "<span class='text-danger'>*</span>" : "") . "
        <span class='text-soft-dark' style='cursor:pointer;' title='$description'><svg width='1em' height='1em' viewBox='0 0 16 16' xmlns='http://www.w3.org/2000/svg' fill='currentColor' class='cursor-pointer text-gray-100 mr-4' data-automation-id='' aria-hidden='true' role='presentation' style='font-size: 16px; vertical-align: -0.175em;'><path d='M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2zm-1 9.5a.5.5 0 0 1-.09-.992L7 10.5h.499v-3H7a.5.5 0 0 1-.492-.41L6.5 7a.5.5 0 0 1 .41-.492L7 6.5h1.5l-.001 4H9a.5.5 0 0 1 .09.992L9 11.5H7zm.879-7.121a.621.621 0 1 1 0 1.242.621.621 0 0 1 0-1.242z' fill-rule='evenodd'></path></svg></span>
        </label>
        <div class='col-xxl-9'>
            <div class='row'>
                <div class='col-xxl-9 pl-0'>
                    <input type='$measureType' class='form-control' 
                        name='{$namePrefix}[measure]' 
                        " . ($step ? "step='$step'" : "") . "
                        " . ($min !== '' ? "min='$min'" : "") . "
                        " . ($max !== '' ? "max='$max'" : "") . "
                        " . ($measureRequired ? "required" : "") . "
                        placeholder='" . ($measureProp['examples'][0] ?? '') . "'>
                </div>
                <div class='col-xxl-3 pr-0'>
                    <select class='form-control aiz-selectpicker' 
                        name='{$namePrefix}[unit]' 
                        " . ($unitRequired ? "required" : "") . ">
                        $unitOptions
                    </select>
                </div>
            </div>
            </div>
            </div>";
            // <small class='text-muted fs-12'>$description</small>
}


    /**
     * Parse a single property
     */
    protected function parseProperty(string $name, array $property, string $path, array $parentRequired = []): ?array
    {
        $field = [
            'name' => $name,
            'path' => $path,
            'title' => $property['title'] ?? ucwords(str_replace('_', ' ', $name)),
            'description' => $property['description'] ?? null,
            'type' => $property['type'] ?? 'string',
            'required' => in_array($name, $parentRequired),
            'validation' => $this->buildValidation($property, $parentRequired, $name),
        ];

        // Handle different field types
        switch ($property['type']) {
            case 'object':
                $field['field_type'] = 'object';
                $field['children'] = $this->parseProperties(
                    $property['properties'] ?? [],
                    $path,
                    $property['required'] ?? []
                );
                break;

            case 'array':
                $field['field_type'] = 'array';
                $field['min_items'] = $property['minItems'] ?? 0;
                $field['max_items'] = $property['maxItems'] ?? null;
                
                if (isset($property['items'])) {
                    if (isset($property['items']['enum'])) {
                        $field['items_type'] = 'enum';
                        $field['options'] = $property['items']['enum'];
                    } elseif (isset($property['items']['properties'])) {
                        $field['items_type'] = 'object';
                        $field['item_schema'] = $this->parseProperties(
                            $property['items']['properties'],
                            $path . '.[]',
                            $property['items']['required'] ?? []
                        );
                    } else {
                        $field['items_type'] = $property['items']['type'] ?? 'string';
                    }
                }
                break;

            case 'string':
                if (isset($property['enum'])) {
                    $field['field_type'] = 'select';
                    $field['options'] = $property['enum'];
                } elseif (isset($property['format']) && $property['format'] === 'uri') {
                    $field['field_type'] = 'url';
                } elseif (isset($property['format']) && $property['format'] === 'date-time') {
                    $field['field_type'] = 'datetime';
                } elseif (isset($property['maxLength']) && $property['maxLength'] > 500) {
                    $field['field_type'] = 'textarea';
                } else {
                    $field['field_type'] = 'text';
                }
                
                $field['min_length'] = $property['minLength'] ?? null;
                $field['max_length'] = $property['maxLength'] ?? null;
                break;

            case 'number':
            case 'integer':
                $field['field_type'] = 'number';
                $field['minimum'] = $property['minimum'] ?? null;
                $field['maximum'] = $property['maximum'] ?? null;
                $field['multiple_of'] = $property['multipleOf'] ?? null;
                break;
        }

        return $field;
    }

    /**
     * Build Laravel validation rules
     */
    protected function buildValidation(array $property, array $parentRequired, string $name): array
    {
        $rules = [];

        if (in_array($name, $parentRequired)) {
            $rules[] = 'required';
        }

        switch ($property['type'] ?? 'string') {
            case 'string':
                if (isset($property['enum'])) {
                    $rules[] = 'in:' . implode(',', $property['enum']);
                }
                if (isset($property['minLength'])) {
                    $rules[] = "min:{$property['minLength']}";
                }
                if (isset($property['maxLength'])) {
                    $rules[] = "max:{$property['maxLength']}";
                }
                if (isset($property['format']) && $property['format'] === 'uri') {
                    $rules[] = 'url';
                }
                break;

            case 'number':
            case 'integer':
                $rules[] = $property['type'] === 'integer' ? 'integer' : 'numeric';
                if (isset($property['minimum'])) {
                    $rules[] = "min:{$property['minimum']}";
                }
                if (isset($property['maximum'])) {
                    $rules[] = "max:{$property['maximum']}";
                }
                break;

            case 'array':
                $rules[] = 'array';
                if (isset($property['minItems'])) {
                    $rules[] = "min:{$property['minItems']}";
                }
                break;
        }

        return $rules;
    }

    /**
     * Get specific section fields
     */
    public function getSection(string $sectionPath): ?array
    {
        $fields = $this->parseSchema();
        
        foreach ($fields as $field) {
            if ($field['path'] === $sectionPath) {
                return $field;
            }
        }

        return null;
    }
}