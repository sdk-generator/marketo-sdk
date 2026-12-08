<?php

declare(strict_types=1);

namespace MarketoSDK\Rest\Asset\V2\Email;

final class CloneResource extends \MarketoSDK\MarketoEngageRESTAPISDK
{
    /** POST /rest/asset/v2/email/clone [operationId: cloneContentUsingPOST_email] */
    /**
     * Clone Email
     *
     * Clones an existing email asset. Required Permissions: Read-Write Assets, Access Design Studio, Edit Email.
     */
    public static function post(\MarketoSDK\DTOs\CloneAssetRequest $body, ?\MarketoSDK\Params\Query\Rest\Asset\V2\Email\CloneResource\Post $query = null, ?\MarketoSDK\Headers\Rest\Asset\V2\Email\CloneResource\Post $headers = null): \MarketoSDK\DTOs\EmailNewResponse|\MarketoSDK\DTOs\ErrorResponse|null
    {
        return self::client()->resource(\MarketoSDK\Resources\Rest\Asset\V2\Email\CloneResource::class)->post($body, $query, $headers);
    }
}
