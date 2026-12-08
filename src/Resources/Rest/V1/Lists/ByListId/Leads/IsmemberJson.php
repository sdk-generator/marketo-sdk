<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\Lists\ByListId\Leads;

final class IsmemberJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/lists/{listId}/leads/ismember.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\ListOperationOutputData',
        'validation' => [
            'listId' => [
                'format' => 'int32',
            ],
        ],
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\ListOperationRequest',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

    /**
     * Member of List
     *
     * Checks if leads are members of a given static list. Required Permissions: Read-Write Lead
     */
    public function get(int $listId, \MarketoSDK\DTOs\ListOperationRequest|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\MarketoSDK\Params\Query\Rest\V1\Lists\ByListId\Leads\IsmemberJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\ListOperationOutputData
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\ListOperationOutputData $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['listId' => $listId], body: $body, query: $query);
        return $result;
    }
}
