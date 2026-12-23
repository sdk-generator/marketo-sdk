<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartListResponse;
use \MarketoSDK\Query\GetSmartListByNameUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1SmartListByNameJsonApi extends MarketoSDK
{
    public static function get(
        GetSmartListByNameUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfSmartListResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/smartList/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSmartListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
