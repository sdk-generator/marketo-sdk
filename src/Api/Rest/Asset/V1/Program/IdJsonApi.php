<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Program;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfProgramResponse, UpdateProgramRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Program\IdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        IdJson $path,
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
        IdJson $path,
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
