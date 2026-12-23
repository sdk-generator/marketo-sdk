<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfStaticListResponse;
use \MarketoSDK\Query\GetStaticListByNameUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1StaticListByNameJsonApi extends MarketoSDK
{
    public static function get(
        GetStaticListByNameUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfStaticListResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/staticList/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfStaticListResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
