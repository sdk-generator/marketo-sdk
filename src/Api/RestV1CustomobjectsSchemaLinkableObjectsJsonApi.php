<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfObjectLinkableObject;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1CustomobjectsSchemaLinkableObjectsJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfObjectLinkableObject {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/customobjects/schema/linkableObjects.json',
            auth: [],
            responses: [200 => ResponseOfObjectLinkableObject::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
