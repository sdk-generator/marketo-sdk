<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Bulk\V1;

final class LeadsJson extends \MarketoSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/bulk/v1/leads.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\ImportLead\\Response',
        'requestMediaType' => 'multipart/form-data',
        'bodyParts' => [
            'file' => [
                'contentType' => null,
                'filename' => 'file.bin',
            ],
        ],
    ];

    /**
     * Import Leads
     *
     * Imports a file containing data records into the target instance. Required Permissions: Read-Write Lead
     */
    public function post(\MarketoSDK\DTOs\Bulk\V1\LeadsJson\Post $body, ?\MarketoSDK\Params\Query\Bulk\V1\LeadsJson\Post $query = null): \MarketoSDK\DTOs\ResponseOf\ImportLead\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\ImportLead\Response $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body, query: $query);
        return $result;
    }
}
