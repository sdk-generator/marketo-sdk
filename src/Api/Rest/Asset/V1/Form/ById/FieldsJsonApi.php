<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{AddFormFieldRequest, ResponseOfLpFormFieldResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\FieldsJson;
use \MarketoSDK\Query\Rest\Asset\V1\Form\ById\FieldsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FieldsJsonApi extends MarketoSDK
{
    public static function getById(
        FieldsJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLpFormFieldResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/form/{id}/fields.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLpFormFieldResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        FieldsJson $path,
        AddFormFieldRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLpFormFieldResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/fields.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpFormFieldResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
