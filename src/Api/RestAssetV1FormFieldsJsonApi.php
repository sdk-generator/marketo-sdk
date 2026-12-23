<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{AddFormFieldRequest, ResponseOfFieldsMetaDataResponse, ResponseOfLpFormFieldResponse};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \MarketoSDK\Query\{GetFormFieldByFormVidUsingGETQuery, MaxReturnOffsetQueryc2c3a214};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormFieldsJsonApi extends MarketoSDK
{
    public static function get(
        ?MaxReturnOffsetQueryc2c3a214 $query = null,
        ?Connector $connector = null,
    ): ResponseOfFieldsMetaDataResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/form/fields.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFieldsMetaDataResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function getById(
        IdPathdb55e3c2 $path,
        ?GetFormFieldByFormVidUsingGETQuery $query = null,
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
        IdPathdb55e3c2 $path,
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
