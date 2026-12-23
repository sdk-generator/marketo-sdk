<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateStaticListRequest, ResponseOfStaticListResponse};
use \MarketoSDK\Query\GetStaticListsUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1StaticListsJsonApi extends MarketoSDK
{
    public static function get(
        ?GetStaticListsUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfStaticListResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/staticLists.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfStaticListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateStaticListRequest $body,
        ?Connector $connector = null,
    ): ResponseOfStaticListResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/staticLists.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfStaticListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
