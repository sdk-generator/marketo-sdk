<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Programs\Members\Schema;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateLeadFieldRequest, ResponseOfCreateLeadField, ResponseOfLeadField};
use \MarketoSDK\Query\Rest\V1\Programs\Members\Schema\FieldsJson\Get;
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
