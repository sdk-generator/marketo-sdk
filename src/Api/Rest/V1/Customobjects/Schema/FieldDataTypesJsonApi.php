<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Customobjects\Schema;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfCustomObjectTypeFieldDataTypes;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FieldDataTypesJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfCustomObjectTypeFieldDataTypes {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/customobjects/schema/fieldDataTypes.json',
            auth: [],
            responses: [200 => ResponseOfCustomObjectTypeFieldDataTypes::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
