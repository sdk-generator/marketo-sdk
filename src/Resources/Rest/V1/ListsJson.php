<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\V1;

final class ListsJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/v1/lists.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\StaticList',
    ];

    /**
     * Get Lists
     *
     * Returns a set of static list records based on given filter parameters. Required Permissions: Read-Only Lead, Read-Write Lead
     */
    public function get(?\MarketoSDK\Params\Query\Rest\V1\ListsJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\StaticList
    {
        /** @var \MarketoSDK\DTOs\ResponseOf\StaticList $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
