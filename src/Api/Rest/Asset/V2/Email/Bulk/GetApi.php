<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Email\Bulk;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{BulkGetRequest, EmailNewResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Email\Bulk\Get\Post as GetPost;
use \MarketoSDK\Query\Rest\Asset\V2\Email\Bulk\Get\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class GetApi extends MarketoSDK
{
    public static function post(
        Post $query,
        BulkGetRequest $body,
        GetPost $headers = new GetPost(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email/bulk/get',
            query: $query,
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => EmailNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
