<?php

// Controller Method
class DynamicFormController extends Controller
{
    /**
     * Generate form via AJAX request
     */
    public function generateFormAjax(Request $request)
    {
        $schemaArray = $request->input('schema', []);
        
        // Parse the schema
        $result = $this->parseSchema($schemaArray);
        $parser = $result['parser_instance'];
        
        // Prepare data for the view
        $formData = [
            'fields' => $result['data']['fields'],
            'components' => $result['data']['form_components'],
            'sections' => $parser->getFieldsBySection(),
            'validation_rules' => $result['data']['validation_rules'],
            'form_id' => 'dynamic_form_' . time()
        ];
        
        // Render the form view as HTML string
        $html = view('backend.product.products.dynamic-form', $formData)->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'validation_rules' => $result['data']['validation_rules'],
            'sections_count' => count($formData['sections'])
        ]);
    }
    
    /**
     * Get form section via AJAX
     */
    public function getFormSection(Request $request)
    {
        $schemaArray = $request->input('schema', []);
        $sectionName = $request->input('section', '');
        
        $result = $this->parseSchema($schemaArray);
        $parser = $result['parser_instance'];
        $sections = $parser->getFieldsBySection();
        
        if (!isset($sections[$sectionName])) {
            return response()->json(['error' => 'Section not found'], 404);
        }
        
        $html = view('backend.product.products.form-section', [
            'sectionName' => $sectionName,
            'fields' => $sections[$sectionName],
            'components' => $result['data']['form_components']
        ])->render();
        
        return response()->json([
            'success' => true,
            'html' => $html,
            'section' => $sectionName
        ]);
    }
}