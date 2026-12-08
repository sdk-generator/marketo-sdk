<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\File;

final class ByNameJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/file/byName.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\File\\Response',
    ];

    /**
     * Get File by Name
     *
     * Returns files records for the given name. Required Permissions: Read-Only Assets, Read-Write Assets
     */
    public function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\File\ByNameJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\File\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\File\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
