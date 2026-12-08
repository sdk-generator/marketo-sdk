<?php

declare(strict_types=1);

namespace MarketoSDK\Rest\Asset\V1;

final class TagTypesJson extends \MarketoSDK\MarketoEngageRESTAPISDK
{
    /** GET /rest/asset/v1/tagTypes.json [operationId: getTagTypesUsingGET] */
    /**
     * Get Tag Types
     *
     * Retrieves a list of available tag types. Required Permissions: Read-Only Assets, Read-Write Assets
     */
    public static function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\TagTypesJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\TagResponseGetAll
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\Asset\V1\TagTypesJson::class)->get($query);
    }
}
