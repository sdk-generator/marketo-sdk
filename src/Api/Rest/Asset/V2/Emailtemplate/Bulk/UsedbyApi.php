<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Emailtemplate\Bulk;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{BulkUsedByRequest, BulkUsedByResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Emailtemplate\Bulk\Usedby\Post as UsedbyPost;
use \MarketoSDK\Query\Rest\Asset\V2\Emailtemplate\Bulk\Usedby\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UsedbyApi extends MarketoSDK
{
    public static function post(
        Post $query,
        BulkUsedByRequest $body,
        UsedbyPost $headers = new UsedbyPost(),
        ?Connector $connector = null,
    ): BulkUsedByResponse|ErrorResponse|null {
        /** @var BulkUsedByResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/emailtemplate/bulk/usedby',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => BulkUsedByResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
