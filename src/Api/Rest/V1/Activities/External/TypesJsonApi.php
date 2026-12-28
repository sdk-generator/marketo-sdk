<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Activities\External;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfCustomActivityType;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TypesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfCustomActivityType {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/activities/external/types.json',
            auth: [],
            responses: [200 => ResponseOfCustomActivityType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
