<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLeadChange;
use \MarketoSDK\Query\GetLeadChangesUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ActivitiesLeadchangesJsonApi extends MarketoSDK
{
    public static function get(
        GetLeadChangesUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfLeadChange {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/activities/leadchanges.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLeadChange::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
