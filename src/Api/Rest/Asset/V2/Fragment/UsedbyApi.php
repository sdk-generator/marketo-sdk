<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Fragment;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ErrorResponse, UsedByRequestDto, UsedByResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Fragment\Usedby\Post as UsedbyPost;
use \MarketoSDK\Query\Rest\Asset\V2\Fragment\Usedby\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UsedbyApi extends MarketoSDK
{
    public static function post(
        Post $query,
        UsedByRequestDto $body,
        UsedbyPost $headers = new UsedbyPost(),
        ?Connector $connector = null,
    ): UsedByResponse|ErrorResponse|null {
        /** @var UsedByResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment/usedby',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => UsedByResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
