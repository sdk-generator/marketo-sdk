<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateEmailV2Request, EmailNewResponse, ErrorResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Email\Post as EmailPost;
use \MarketoSDK\Headers\Rest\Asset\V2\Email\ById\Get as ByIdGet;
use \MarketoSDK\Query\Rest\Asset\V2\Email\Post;
use \MarketoSDK\Query\Rest\Asset\V2\Email\ById\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class EmailApi extends MarketoSDK
{
    public static function post(
        Post $query,
        CreateEmailV2Request $body,
        EmailPost $headers = new EmailPost(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/email',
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

    public static function getById(
        string $id,
        Get $query,
        ByIdGet $headers = new ByIdGet(),
        ?Connector $connector = null,
    ): EmailNewResponse|ErrorResponse|null {
        /** @var EmailNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/email/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => EmailNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
