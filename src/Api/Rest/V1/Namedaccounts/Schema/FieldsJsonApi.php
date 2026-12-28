<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Namedaccounts\Schema;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLeadField;
use \MarketoSDK\Query\Rest\V1\Namedaccounts\Schema\FieldsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FieldsJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLeadField {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/namedaccounts/schema/fields.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLeadField::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
