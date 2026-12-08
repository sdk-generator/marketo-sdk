<?php

declare(strict_types=1);

namespace MarketoSDK\Rest\Asset\V2;

final class Fragment extends \MarketoSDK\MarketoEngageRESTAPISDK
{
    /** POST /rest/asset/v2/fragment [operationId: createContentUsingPOST_fragment] */
    /**
     * Create Fragment
     *
     * Creates a new fragment. Required Permissions: Read-Write Assets, Access Design Studio, Edit Snippet.
     */
    public static function post(\MarketoSDK\DTOs\Create\Fragment\Request $body, ?\MarketoSDK\Params\Query\Rest\Asset\V2\Fragment\Post $query = null, ?\MarketoSDK\Headers\Rest\Asset\V2\Fragment\Post $headers = null): \MarketoSDK\DTOs\FragmentNewResponse|\MarketoSDK\DTOs\ErrorResponse|null
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\Asset\V2\Fragment::class)->post($body, $query, $headers);
    }

    /** GET /rest/asset/v2/fragment/{id} [operationId: getContentUsingGET_fragment] */
    /**
     * Get Fragment by Id
     *
     * Retrieves a fragment by its ID. Required Permissions: Read-Only Assets, Access Design Studio, Access Snippet.
     */
    public static function getById(string $id, ?\MarketoSDK\Params\Query\Rest\Asset\V2\Fragment\ById\Get $query = null, ?\MarketoSDK\Headers\Rest\Asset\V2\Fragment\ById\Get $headers = null): \MarketoSDK\DTOs\FragmentNewResponse|\MarketoSDK\DTOs\ErrorResponse|null
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\Asset\V2\Fragment::class)->getById($id, $query, $headers);
    }
}
