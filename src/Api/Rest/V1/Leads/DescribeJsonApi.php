<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Leads;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLeadAttribute;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DescribeJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfLeadAttribute {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/leads/describe.json',
            auth: [],
            responses: [200 => ResponseOfLeadAttribute::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
