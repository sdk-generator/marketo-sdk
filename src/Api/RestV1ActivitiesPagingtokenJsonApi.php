<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfVoid;
use \MarketoSDK\Query\GetActivitiesPagingTokenUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ActivitiesPagingtokenJsonApi extends MarketoSDK
{
    public static function get(
        GetActivitiesPagingTokenUsingGETQuery $query,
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
