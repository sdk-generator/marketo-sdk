<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\Program;

final class ByTagJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/program/byTag.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Program\\Response',
    ];

    /**
     * Get Programs by Tag
     *
     * Retrieves a list of programs matching the tag type and tag values given. Required Permissions: Read-Only Assets, Read-Write Assets
     */
    public function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\Program\ByTagJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\Program\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\Program\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
