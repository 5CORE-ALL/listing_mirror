<?php 

namespace App\Services\Amazon;

class AmazonPayloadMapper
{
    protected array $schema;

    public function __construct(array $schema)
    {
        $this->schema = $schema;
    }

    public function map(array $rawPayload): array
    {
        $mapped = [];

        foreach ($rawPayload as $key => $value) {
            if (!isset($this->schema['types'][$key])) {
                continue; // Skip unknown fields
            }

            $type = $this->schema['types'][$key];

            if ($type === 'string') {
                $mapped[$key] = [[ 'value' => (string) $value ]];
            }

            elseif ($type === 'enum') {
                $validEnums = $this->schema['enums'][$key] ?? [];
                if (in_array($value, $validEnums)) {
                    $mapped[$key] = [[ 'value' => $value ]];
                }
            }

            elseif ($type === 'array') {
                $mapped[$key] = collect($value)->map(fn($v) => [ 'value' => $v ])->toArray();
            }

            // Add more types as needed (e.g., boolean, integer)
        }

        return $mapped;
    }
}