<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2\Email\ById;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{EmailNewResponse, ErrorResponse, UpdateEmailRequest};
use \MarketoSDK\Headers\Rest\Asset\V2\Email\ById\Update\Post as UpdatePost;
use \MarketoSDK\Query\Rest\Asset\V2\Email\ById\Update\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class UpdateApi extends MarketoSDK
{
    public static function postById(
        string $id,
        Post $query,
        UpdateEmailRequest|null $body = null,
        UpdatePost $headers = new UpdatePost(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email/{id}/update',
            path: new UriParams(['id' => $id]),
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
