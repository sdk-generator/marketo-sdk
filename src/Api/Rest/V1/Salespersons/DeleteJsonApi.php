<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Salespersons;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteSalesPersonRequest, ResponseOfSalesPerson};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function post(
        DeleteSalesPersonRequest $body,
        ?Connector $connector = null,
    ): ResponseOfSalesPerson {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/salespersons/delete.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfSalesPerson::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
