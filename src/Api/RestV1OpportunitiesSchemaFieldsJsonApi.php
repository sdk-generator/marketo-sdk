<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLeadField;
use \MarketoSDK\Query\BatchSizeNextPageTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1OpportunitiesSchemaFieldsJsonApi extends MarketoSDK
{
    public static function get(
        ?BatchSizeNextPageTokenQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLeadField {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/opportunities/schema/fields.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLeadField::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
