<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Program\Members;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfProgramMemberAttributes;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DescribeJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfProgramMemberAttributes {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/program/members/describe.json',
            auth: [],
            responses: [200 => ResponseOfProgramMemberAttributes::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
