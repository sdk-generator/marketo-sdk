<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Opportunities;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{LookupCustomObjectRequest, ResponseOfCustomObject, SyncCustomObjectRequest};
use \MarketoSDK\Query\Rest\V1\Opportunities\RolesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RolesJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        LookupCustomObjectRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfCustomObject {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/opportunities/roles.json',
            query: $query,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObject::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        SyncCustomObjectRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCustomObject {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/opportunities/roles.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObject::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
