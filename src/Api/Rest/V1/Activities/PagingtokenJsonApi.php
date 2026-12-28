<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Activities;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfVoid;
use \MarketoSDK\Query\Rest\V1\Activities\PagingtokenJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class PagingtokenJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfVoid {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/activities/pagingtoken.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfVoid::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
