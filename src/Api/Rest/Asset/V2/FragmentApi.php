<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V2;

use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateFragmentRequest, ErrorResponse, FragmentNewResponse};
use \MarketoSDK\Headers\Rest\Asset\V2\Fragment\Post as FragmentPost;
use \MarketoSDK\Headers\Rest\Asset\V2\Fragment\ById\Get as ByIdGet;
use \MarketoSDK\Query\Rest\Asset\V2\Fragment\Post;
use \MarketoSDK\Query\Rest\Asset\V2\Fragment\ById\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class FragmentApi extends MarketoSDK
{
    public static function post(
        Post $query,
        CreateFragmentRequest $body,
        FragmentPost $headers = new FragmentPost(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/rest/asset/v2/fragment',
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

    public static function getById(
        string $id,
        Get $query,
        ByIdGet $headers = new ByIdGet(),
        ?Connector $connector = null,
    ): FragmentNewResponse|ErrorResponse|null {
        /** @var FragmentNewResponse|ErrorResponse|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/rest/asset/v2/fragment/{id}',
            path: new UriParams(['id' => $id]),
            query: $query,
            headers: $headers,
            auth: [],
            responses: [200 => FragmentNewResponse::class, 'default' => ErrorResponse::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
