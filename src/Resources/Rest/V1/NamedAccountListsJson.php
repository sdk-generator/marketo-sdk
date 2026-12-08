<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1;

final class NamedAccountListsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/namedAccountLists.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\NamedAccountList',
    ];

    /**
     * Get Named Account Lists
     *
     * Retrieves a list of named account list records based on the filter type and values given. Required Permissions: Read-Only Named Account List, Read-Write Named Account List
     */
    public function get(?\MarketoSDK\Params\Query\Rest\V1\NamedAccountListsJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\NamedAccountList
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\NamedAccountList $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }

    private const array POST = [
        'method' => 'POST',
        'path' => '/rest/v1/namedAccountLists.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\NamedAccountList',
        'requestBody' => [
            'type' => '\\MarketoSDK\\DTOs\\Sync\\NamedAccountList\\Request',
            'nullable' => false,
            'required' => true,
            'rules' => [],
        ],
    ];

    /**
     * Sync Named Account Lists
     *
     * Creates and/or updates named account list records. Required Permissions: Read-Write Named Account List
     */
    public function post(\MarketoSDK\DTOs\Sync\NamedAccountList\Request $body): \MarketoSDK\DTOs\ResponseOf\NamedAccountList
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\NamedAccountList $result */
        $result = $this->executeInputs(self::operation(self::POST), body: $body);
        return $result;
    }
}
