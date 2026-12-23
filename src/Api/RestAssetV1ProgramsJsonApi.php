<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateProgramRequest, ResponseOfBrowseAllPrograms, ResponseOfProgramResponse};
use \MarketoSDK\Query\BrowseProgramsUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1ProgramsJsonApi extends MarketoSDK
{
    public static function get(
        ?BrowseProgramsUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfBrowseAllPrograms {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/programs.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfBrowseAllPrograms::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateProgramRequest $body,
        ?Connector $connector = null,
    ): ResponseOfProgramResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/programs.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfProgramResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
