<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfSalesPerson, SyncSalesPersonRequest};
use \MarketoSDK\Query\Rest\V1\SalespersonsJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SalespersonsJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfSalesPerson {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/salespersons.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfSalesPerson::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        SyncSalesPersonRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSalesPerson {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/salespersons.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSalesPerson::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
