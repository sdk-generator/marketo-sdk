<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\StaticList;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfStaticListResponse;
use \MarketoSDK\Query\Rest\Asset\V1\StaticList\ByNameJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByNameJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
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
