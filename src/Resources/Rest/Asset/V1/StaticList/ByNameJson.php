<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\StaticList;

final class ByNameJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/staticList/byName.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\StaticList\\Response',
    ];

    /**
     * Get Static List by Name
     *
     * Retrieves a Static List record by its name. Required Permissions: Read-Asset or Read-Write Asset
     */
    public function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\StaticList\ByNameJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\StaticList\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\StaticList\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
