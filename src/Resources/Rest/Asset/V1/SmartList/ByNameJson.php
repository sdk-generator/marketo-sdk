<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\SmartList;

final class ByNameJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/smartList/byName.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\SmartList\\Response',
    ];

    /**
     * Get Smart List by Name
     *
     * Retrieves a Smart List record by its name. Required Permissions: Read-Asset or Read-Write Asset
     */
    public function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\SmartList\ByNameJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\SmartList\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\SmartList\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
