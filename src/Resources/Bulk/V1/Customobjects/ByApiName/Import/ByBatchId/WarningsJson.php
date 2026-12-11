<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Bulk\V1\Customobjects\ByApiName\Import\ByBatchId;

final class WarningsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/bulk/v1/customobjects/{apiName}/import/{batchId}/warnings.json',
        'responseType' => '\\stdClass',
        'validation' => [
            'batchId' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Get Import Custom Object Warnings
     *
     * Returns the list of warnings for the import batch job. Required Permissions: Read-Write Custom Object
     */
    public function get(\MarketoSDK\PathParams\Bulk\V1\Customobjects\ByApiName\Import\ByBatchId\WarningsJson $identifier): \stdClass
    {
        /** @var \stdClass $result */
        $result = $this->executeInputs(self::operation(self::GET), path: $identifier);
        return $result;
    }
}
