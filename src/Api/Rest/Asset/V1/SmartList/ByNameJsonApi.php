<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\SmartList;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfSmartListResponse;
use \MarketoSDK\Query\Rest\Asset\V1\SmartList\ByNameJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByNameJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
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
