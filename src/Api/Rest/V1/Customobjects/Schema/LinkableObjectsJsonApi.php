<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Customobjects\Schema;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfObjectLinkableObject;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LinkableObjectsJsonApi extends MarketoSDK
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
