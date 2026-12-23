<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfTagResponseGetAll;
use \MarketoSDK\Query\MaxReturnOffsetQueryfd1d1da7;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1TagTypesJsonApi extends MarketoSDK
{
    public static function get(
        ?MaxReturnOffsetQueryfd1d1da7 $query = null,
        ?Connector $connector = null,
    ): ResponseOfTagResponseGetAll {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/tagTypes.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfTagResponseGetAll::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
