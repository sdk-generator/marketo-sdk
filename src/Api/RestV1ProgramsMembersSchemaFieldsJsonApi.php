<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateLeadFieldRequest, ResponseOfCreateLeadField, ResponseOfLeadField};
use \MarketoSDK\Query\BatchSizeNextPageTokenQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1ProgramsMembersSchemaFieldsJsonApi extends MarketoSDK
{
    public static function get(
        ?BatchSizeNextPageTokenQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLeadField {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/programs/members/schema/fields.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLeadField::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateLeadFieldRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCreateLeadField {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/programs/members/schema/fields.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCreateLeadField::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
