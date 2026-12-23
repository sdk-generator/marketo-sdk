<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfActivity;
use \MarketoSDK\Query\GetLeadActivitiesUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ActivitiesJsonApi extends MarketoSDK
{
    public static function get(
        GetLeadActivitiesUsingGETQuery $query,
        ?Connector $connector = null,
    ): ResponseOfActivity {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/activities.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfActivity::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
