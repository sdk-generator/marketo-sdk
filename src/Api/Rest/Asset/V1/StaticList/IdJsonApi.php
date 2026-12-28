<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\StaticList;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfStaticListResponse, UpdateStaticListRequest};
use \MarketoSDK\Path\Rest\Asset\V1\StaticList\IdJson\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        int $id,
        ?Connector $connector = null,
    ): ResponseOfStaticListResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/staticList/{id}.json',
            path: new UriParams(['id' => $id]),
            auth: [],
            responses: [200 => ResponseOfStaticListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        Post $path,
        UpdateStaticListRequest $body,
        ?Connector $connector = null,
    ): ResponseOfStaticListResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/staticList/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfStaticListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
