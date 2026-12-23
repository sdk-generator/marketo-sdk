<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfProgramResponse;
use \MarketoSDK\Query\GetProgramListByTagUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1ProgramByTagJsonApi extends MarketoSDK
{
    public static function get(
        GetProgramListByTagUsingGETQuery $query,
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
