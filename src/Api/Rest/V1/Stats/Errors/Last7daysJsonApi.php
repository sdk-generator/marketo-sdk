<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Stats\Errors;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfErrorsData;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Last7daysJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfErrorsData {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/stats/errors/last7days.json',
            auth: [],
            responses: [200 => ResponseOfErrorsData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
