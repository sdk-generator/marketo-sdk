<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Bulk\V1\Program\Members\Import\ByBatchId;

final class WarningsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/bulk/v1/program/members/import/{batchId}/warnings.json',
        'responseType' => '\\stdClass',
        'validation' => [
            'batchId' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Get Import Program Member Warnings
     *
     * Returns the list of warnings for the import batch job. Required Permissions: Read-Write Lead
     */
    public function get(int $batchId): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['batchId' => $batchId]);
        return $result;
    }
}
