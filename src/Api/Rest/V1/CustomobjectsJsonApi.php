<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfObjectMetaData;
use \MarketoSDK\Query\Rest\V1\CustomobjectsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CustomobjectsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfObjectMetaData {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/customobjects.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfObjectMetaData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
