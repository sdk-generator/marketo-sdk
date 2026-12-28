<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Activities;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLeadChange;
use \MarketoSDK\Query\Rest\V1\Activities\LeadchangesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LeadchangesJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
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
