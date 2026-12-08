<?php

declare(strict_types=1);

namespace MarketoSDK\Rest\Asset\V2\Email\ById;

final class Update extends \MarketoSDK\MarketoEngageRESTAPISDK
{
    /** POST /rest/asset/v2/email/{id}/update [operationId: updateContentUsingPOST_email] */
    /**
     * Update Email
     *
     * Updates an existing email asset. Required Permissions: Read-Write Assets, Access Design Studio, Edit Email.
     */
    public static function post(string $id, \MarketoSDK\DTOs\Update\Email\Request|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\MarketoSDK\Params\Query\Rest\Asset\V2\Email\ById\Update\Post $query = null, ?\MarketoSDK\Headers\Rest\Asset\V2\Email\ById\Update\Post $headers = null): \MarketoSDK\DTOs\EmailNewResponse|\MarketoSDK\DTOs\ErrorResponse|null
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\Asset\V2\Email\ById\Update::class)->post($id, $body, $query, $headers);
    }
}
