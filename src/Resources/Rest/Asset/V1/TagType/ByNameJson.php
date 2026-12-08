<?php

declare(strict_types=1);

namespace MarketoSDK\Resources\Rest\Asset\V1\TagType;

final class ByNameJson extends \MarketoSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/rest/asset/v1/tagType/byName.json',
        'responseType' => '\\MarketoSDK\\DTOs\\ResponseOf\\Tag\\Response',
    ];

    /**
     * Get Tag By Name
     *
     * Retrieves a tag by its name. This will also return the set of valid values for the tag. Required Permissions: Read-Only Assets, Read-Write Assets
     */
    public function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\TagType\ByNameJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\Tag\Response
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \MarketoSDK\DTOs\ResponseOf\Tag\Response $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
