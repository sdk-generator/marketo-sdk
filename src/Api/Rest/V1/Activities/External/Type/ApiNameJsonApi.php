<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Activities\External\Type;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CustomActivityTypeRequest, ResponseOfCustomActivityType};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ApiNameJsonApi extends MarketoSDK
{
    public static function post(
        string $apiName,
        CustomActivityTypeRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCustomActivityType {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/activities/external/type/{apiName}.json',
            path: new UriParams(['apiName' => $apiName]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomActivityType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
