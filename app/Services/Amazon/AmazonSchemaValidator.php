<?php 
namespace App\Services;

use Opis\JsonSchema\Validator;
use Opis\JsonSchema\Schema;
use Opis\JsonSchema\Errors\ValidationError;
use Illuminate\Support\Facades\Storage;

class SchemaValidatorService
{
    public function validatePayload(array $payload, string $schemaPath): array
    {
        $schemaJson = Storage::disk('local')->get($schemaPath);
        $schema = Schema::fromJsonString($schemaJson);

        $validator = new Validator();
        $result = $validator->validate($payload, $schema);

        if ($result->isValid()) {
            return ['valid' => true, 'errors' => []];
        }

        $errors = [];
        foreach ($result->error()->subErrors() as $error) {
            $errors[] = [
                'message' => $error->message(),
                'path' => $error->dataPointer(),
                'keyword' => $error->keyword(),
            ];
        }

        return ['valid' => false, 'errors' => $errors];
    }
}