<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Programs\Members;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfProgramMemberAttributes2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DescribeJsonApi extends MarketoSDK
{
    public static function get(
        ?Connector $connector = null,
    ): ResponseOfProgramMemberAttributes2 {
        return self::call(
            method: Methods::GET,
            uri: '/rest/v1/programs/members/describe.json',
            auth: [],
            responses: [200 => ResponseOfProgramMemberAttributes2::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
