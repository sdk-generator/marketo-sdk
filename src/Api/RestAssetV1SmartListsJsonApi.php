<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateSmartListRequest, ResponseOfSmartListResponse};
use \MarketoSDK\Query\GetSmartListsUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartListsJsonApi extends MarketoSDK
{
    public static function get(
        ?GetSmartListsUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartLists.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateSmartListRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/smartLists.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSmartListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
