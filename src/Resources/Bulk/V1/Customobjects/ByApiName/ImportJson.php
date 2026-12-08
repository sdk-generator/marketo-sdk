<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Bulk\V1\Customobjects\ByApiName;

final class ImportJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/bulk/v1/customobjects/{apiName}/import.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\ImportCustomObject\\Response',
        'requestMediaType' => 'multipart/form-data',
        'bodyParts' => [
            'file' => [
                'contentType' => null,
                'filename' => 'file.bin',
            ],
        ],
    ];

    /**
     * Import Custom Objects
     *
     * Imports a file containing data records into the target instance. Required Permissions: Read-Write Custom Object
     */
    public function post(string $apiName, \MarketoSDK\DTOs\Bulk\V1\Customobjects\ByApiName\ImportJson\Post $body, ?\MarketoSDK\Params\Query\Bulk\V1\Customobjects\ByApiName\ImportJson\Post $query = null): \MarketoSDK\DTOs\ResponseOf\ImportCustomObject\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\ImportCustomObject\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['apiName' => $apiName], body: $body, query: $query);
        return $result;
    }
}
