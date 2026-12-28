<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Programs\Members\Schema\Fields;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLeadField, ResponseOfUpdateLeadField, UpdateLeadFieldRequest};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class FieldApiNameJsonApi extends MarketoSDK
{
    public static function get(
        string $fieldApiName,
        ?Connector $connector = null,
    ): ResponseOfLeadField {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/programs/members/schema/fields/{fieldApiName}.json',
            path: new UriParams(['fieldApiName' => $fieldApiName]),
            auth: [],
            responses: [200 => ResponseOfLeadField::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        string $fieldApiName,
        UpdateLeadFieldRequest $body,
        ?Connector $connector = null,
    ): ResponseOfUpdateLeadField {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/programs/members/schema/fields/{fieldApiName}.json',
            path: new UriParams(['fieldApiName' => $fieldApiName]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfUpdateLeadField::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
