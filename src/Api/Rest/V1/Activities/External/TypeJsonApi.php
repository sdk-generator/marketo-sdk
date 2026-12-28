<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Activities\External;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CustomActivityTypeRequest, ResponseOfCustomActivityType};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TypeJsonApi extends MarketoSDK
{
    public static function post(
        CustomActivityTypeRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCustomActivityType {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/activities/external/type.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomActivityType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
