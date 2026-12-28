<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Stats;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfUsageData;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UsageJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfUsageData {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/stats/usage.json',
            auth: [],
            responses: [200 => ResponseOfUsageData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
