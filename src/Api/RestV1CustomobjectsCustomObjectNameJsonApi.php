<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{LookupCustomObjectRequest, ResponseOfCustomObject, SyncCustomObjectRequest};
use \MarketoSDK\Query\GetCustomObjectsUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class RestV1CustomobjectsCustomObjectNameJsonApi extends MarketoSDK
{
    public static function get(
        string $customObjectName,
        GetCustomObjectsUsingGETQuery $query,
        LookupCustomObjectRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfCustomObject {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/customobjects/{customObjectName}.json',
            path: new UriParams(['customObjectName' => $customObjectName]),
            query: $query,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObject::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        string $customObjectName,
        SyncCustomObjectRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCustomObject {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/customobjects/{customObjectName}.json',
            path: new UriParams(['customObjectName' => $customObjectName]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObject::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
