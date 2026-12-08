<?php

declare(strict_types=1);

namespace MarketoSDK\Rest\Asset\V2;

final class Email extends \MarketoSDK\MarketoEngageRESTAPISDK
{
    /** POST /rest/asset/v2/email [operationId: createContentUsingPOST_email] */
    /**
     * Create Email
     *
     * Creates a new email asset. Required Permissions: Read-Write Assets, Access Design Studio, Edit Email.
     */
    public static function post(\MarketoSDK\DTOs\Create\EmailV2\Request $body, ?\MarketoSDK\Params\Query\Rest\Asset\V2\Email\Post $query = null, ?\MarketoSDK\Headers\Rest\Asset\V2\Email\Post $headers = null): \MarketoSDK\DTOs\EmailNewResponse|\MarketoSDK\DTOs\ErrorResponse|null
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\Asset\V2\Email::class)->post($body, $query, $headers);
    }

    /** GET /rest/asset/v2/email/{id} [operationId: getContentUsingGET_email] */
    /**
     * Get Email by Id
     *
     * Retrieves an email asset by its ID. Required Permissions: Read-Only Assets, Access Design Studio, Access Email.
     */
    public static function getById(string $id, ?\MarketoSDK\Params\Query\Rest\Asset\V2\Email\ById\Get $query = null, ?\MarketoSDK\Headers\Rest\Asset\V2\Email\ById\Get $headers = null): \MarketoSDK\DTOs\EmailNewResponse|\MarketoSDK\DTOs\ErrorResponse|null
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\Asset\V2\Email::class)->getById($id, $query, $headers);
    }
}
