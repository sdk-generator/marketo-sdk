<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Activities;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfActivityType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TypesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfActivityType {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/activities/types.json',
            auth: [],
            responses: [200 => ResponseOfActivityType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
