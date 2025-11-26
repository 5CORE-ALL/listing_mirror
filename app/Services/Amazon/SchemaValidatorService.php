<?php 

namespace App\Services\Amazon;

use App\Models\ProductTypeSchema;
use JsonSchema\SchemaStorage;
use JsonSchema\Validator;
use JsonSchema\Constraints\Factory;
use JsonSchema\Constraints\Constraint;

class SchemaValidatorService
{
    protected array $schema;

    public function __construct(string $productType)
    {
        $this->schema = app(SchemaFetcherService::class)->getSchema($productType);
        
    }


     public function validate(array $payload): array
    {
        $validator = new Validator();

        // Convert payload to object for validation
        $data = json_decode(json_encode($payload));

        // Load schema
        // $schema = (object)['$ref' => 'file://' . realpath($this->schemaPath)];

        // Validate
        $validator->validate($data, $this->schema, Constraint::CHECK_MODE_APPLY_DEFAULTS);

        $diagnostics = [];
        $missing = [];

        if ($validator->isValid()) {
            $status = 'ready';
        } else {
            $status = 'draft';
            foreach ($validator->getErrors() as $error) {
                $diagnostics[] = "[{$error['property']}] {$error['message']}";
                if (str_contains($error['message'], 'is missing')) {
                    $missing[] = $error['property'];
                }
            }
        }

        return [
            'status' => $status,
            'missingAttributes' => $missing,
            'validationLog' => $diagnostics
        ];
    }



    public function validate1(array $payload): array
    {
        $diagnostics = [];
        $missing = [];
        foreach ($this->schema['required'] as $field) {
            if (!array_key_exists($field, $payload) || empty($payload[$field])) {
                $missing[] = $field;
                $diagnostics[] = "✖ {$field}: missing";
            } else {
                $diagnostics[] = "✔ {$field}: present";
            }
        }

        foreach ($payload as $key => $value) {
            if (isset($this->schema['types'][$key])) {
                $type = $this->schema['types'][$key];
                if ($type === 'enum' && isset($this->schema['enums'][$key])) {
                    if (!in_array($value, $this->schema['enums'][$key])) {
                        $diagnostics[] = "✖ {$key}: invalid enum value '{$value}'";
                    }
                }
                // Add more type checks here if needed
            }
        }

        return [
            'status' => count($missing) ? 'draft' : 'ready',
            'missingAttributes' => $missing,
            'validationLog' => $diagnostics
        ];
    }
}