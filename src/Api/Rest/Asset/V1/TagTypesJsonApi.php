<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfTagResponseGetAll;
use \MarketoSDK\Query\Rest\Asset\V1\TagTypesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TagTypesJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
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
