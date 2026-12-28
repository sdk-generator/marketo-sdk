<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Leads;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLeadAttribute2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class Describe2JsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfLeadAttribute2 {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/leads/describe2.json',
            auth: [],
            responses: [200 => ResponseOfLeadAttribute2::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
