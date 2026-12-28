<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Program;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfProgramResponse;
use \MarketoSDK\Query\Rest\Asset\V1\Program\ByTagJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByTagJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfProgramResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/program/byTag.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfProgramResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
