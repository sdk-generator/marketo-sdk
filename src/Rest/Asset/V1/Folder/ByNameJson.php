<?php

declare(strict_types=1);

namespace MarketoSDK\Rest\Asset\V1\Folder;

final class ByNameJson extends \MarketoSDK\MarketoEngageRESTAPISDK
{
    /** GET /rest/asset/v1/folder/byName.json [operationId: getFolderByNameUsingGET] */
    /**
     * Get Folder by Name
     *
     * Returns a folder record for the given name. Required Permissions: Read-Only Assets, Read-Write Assets
     */
    public static function get(?\MarketoSDK\Params\Query\Rest\Asset\V1\Folder\ByNameJson\Get $query = null): \MarketoSDK\DTOs\ResponseOf\Folder\Response
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\Asset\V1\Folder\ByNameJson::class)->get($query);
    }
}
