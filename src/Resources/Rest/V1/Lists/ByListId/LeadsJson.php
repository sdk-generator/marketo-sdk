<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1\Lists\ByListId;

final class LeadsJson extends \MarketoSDK\Client
{
    private const array DELETE = [
        'method' => 'DELETE',
        'path' => '/rest/v1/lists/{listId}/leads.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\ListOperationOutputData',
        'validation' => [
            'listId' => [
                'format' => 'int32',
            ],
        ],
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\ListOperationRequest',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Remove from List
     *
     * Removes a given set of person records from a target static list. Required Permissions: Read-Write Lead
     */
    public function delete(int $listId, \MarketoSDK\DTOs\ListOperationRequest $body, ?\MarketoSDK\Params\Query\Rest\V1\Lists\ByListId\LeadsJson\Delete $query = null): \MarketoSDK\DTOs\ResponseOf\ListOperationOutputData
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\ListOperationOutputData $result */
        $result = $this->executeInputs(self::operation(self::DELETE), path: ['listId' => $listId], body: $body, query: $query);
        return $result;
    }

    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/lists/{listId}/leads.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Lead',
        'validation' => [
            'listId' => [
                'format' => 'int32',
            ],
        ],
    ];

    /**
     * Get Leads By List Id
     *
     * Retrieves person records which are members of the given static list. Required Permissions: Read-Only Lead, Read-Write Lead
     */
    public function get(int $listId, ?\MarketoSDK\Params\Query\Rest\V1\Lists\ByListId\LeadsJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\Lead
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\Lead $result */
        $result = $this->executeInputs(self::operation(self::GET), path: ['listId' => $listId], query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/v1/lists/{listId}/leads.json',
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
     * Add to List
     *
     * Adds a given set of person records to a target static list. There is a limit of 300 lead ids per request. Required Permissions: Read-Write Lead
     */
    public function post(int $listId, \MarketoSDK\DTOs\ListOperationRequest|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\MarketoSDK\Params\Query\Rest\V1\Lists\ByListId\LeadsJson\Post $query = null): \MarketoSDK\DTOs\ResponseOf\ListOperationOutputData
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\ListOperationOutputData $result */
        $result = $this->executeInputs(self::operation(self::POST), path: ['listId' => $listId], body: $body, query: $query);
        return $result;
    }
}
