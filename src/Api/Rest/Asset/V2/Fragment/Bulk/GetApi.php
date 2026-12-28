<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Fragment\Bulk;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{BulkGetRequest, ErrorResponse, FragmentNewResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Fragment\Bulk\Get\Post as GetPost;
use \MarketoSDK\Query\Rest\Asset\V2\Fragment\Bulk\Get\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class GetApi extends MarketoSDK
{
    public static function post(
        Post $query,
        BulkGetRequest $body,
        GetPost $headers = new GetPost(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment/bulk/get',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => FragmentNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
