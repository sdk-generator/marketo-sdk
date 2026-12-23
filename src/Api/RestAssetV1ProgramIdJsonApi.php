<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfProgramResponse, UpdateProgramRequest};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1ProgramIdJsonApi extends MarketoSDK
{
    public static function get(
        IdPathdb55e3c2 $path,
        ?Connector $connector = null,
    ): ResponseOfProgramResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/program/{id}.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfProgramResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdPathdb55e3c2 $path,
        UpdateProgramRequest $body,
        ?Connector $connector = null,
    ): ResponseOfProgramResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/program/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfProgramResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
