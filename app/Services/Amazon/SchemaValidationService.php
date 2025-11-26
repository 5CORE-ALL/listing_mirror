<?php 
namespace App\Services\Amazon;

use Illuminate\Support\Facades\File;
use Opis\JsonSchema\Validator;
use Opis\JsonSchema\Schema;
use Opis\JsonSchema\Errors\ValidationError;
use Opis\JsonSchema\ValidationResult;

class SchemaValidationService
{
    protected Validator $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    /**
     * Load schema from local file path
     */
    public function loadSchema(string $schemaPath): Schema
    {
        $schemaJson = json_decode(File::get($schemaPath));
        return new Schema($schemaJson);
    }

    /**
     * Validate payload against schema
     */
    public function validatePayload(string $payloadPath, Schema $schema): array
    {
        $payload = json_decode(File::get($payloadPath));
        $result = $this->validator->validate($payload, $schema);

        if ($result->isValid()) {
            return [
                'valid' => true,
                'payload' => $payload,
                'errors' => [],
            ];
        }

        return [
            'valid' => false,
            'payload' => $payload,
            'errors' => $this->formatErrors($result),
        ];
    }


    public function validateJsonPayload(object|array $payload, object|array $schema): array
{
    $result = $this->validator->validate($payload, $schema);

    if ($result->isValid()) {
        return [
            'valid' => true,
            'payload' => $payload,
            'errors' => [],
        ];
    }

    return [
        'valid' => false,
        'payload' => $payload,
        'errors' => $this->formatErrors($result),
    ];
}
    /**
     * Format validation errors
     */
    protected function formatErrors(ValidationResult $result): array
    {
        $errors = [];

        foreach ($result->error()->subErrors() as $error) {
            $errors[] = [
                'keyword' => $error->keyword(),
                'path' => $error->instanceLocation(),
                'schema' => $error->keywordLocation(),
                'value' => $error->data(),
                'message' => $this->generateMessage($error),
            ];
        }

        return $errors;
    }

    /**
     * Generate human-readable error message
     */
    protected function generateMessage(ValidationError $error): string
    {
        $path = $error->instanceLocation();
        $keyword = $error->keyword();

        return match ($keyword) {
            'minLength' => "'$path' is too short",
            'maxLength' => "'$path' exceeds maximum length",
            'enum' => "'$path' has an invalid value",
            'required' => "'$path' is required",
            default => "Validation failed at '$path' due to '$keyword'",
        };
    }
}