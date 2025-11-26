<?php

namespace App\Services\Amazon;

use Opis\JsonSchema\{
    Validator,
    ValidationResult,
    Errors\ErrorFormatter,
};


class ProductTypeSchemaParser
{
   protected Schema $schema;

    public function __construct(array $schemaArray)
    {
        dd($schemaArray);
        // $json = json_encode($schemaArray);
        $this->schema = $schemaArray;
    }

    public function getRequiredAttributes(): array
    {
        $required = [];

        $info = $this->schema->info();

        if (!empty($info->required)) {
            $required = array_merge($required, $info->required);
        }

        foreach ($info->allOf ?? [] as $subSchema) {
            if (!empty($subSchema->required)) {
                $required = array_merge($required, $subSchema->required);
            }
        }

        return array_unique($required);
    }

    public function getConditionalRequirements(): array
    {
        $conditionals = [];

        $info = $this->schema->info();

        if (!empty($info->if) && !empty($info->then)) {
            $conditionals[] = [
                'if' => $info->if,
                'then_required' => $info->then->required ?? []
            ];
        }

        return $conditionals;
    }
}

