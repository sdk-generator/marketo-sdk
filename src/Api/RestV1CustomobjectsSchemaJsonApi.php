<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfCustomObjectType, ResponseOfObjectMetaData, SyncCustomObjectTypeRequest};
use \MarketoSDK\Query\ListCustomObjectTypesUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestV1CustomobjectsSchemaJsonApi extends MarketoSDK
{
    public static function get(
        ?ListCustomObjectTypesUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfObjectMetaData {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/customobjects/schema.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfObjectMetaData::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        SyncCustomObjectTypeRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCustomObjectType {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/customobjects/schema.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObjectType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
