<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLandingPageVariableResponse;
use \MarketoSDK\Path\IdPathe8c382b7;
use \MarketoSDK\Query\GetVariablesUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageVariablesJsonApi extends MarketoSDK
{
    public static function getById(
        IdPathe8c382b7 $path,
        ?GetVariablesUsingGETQuery $query = null,
        ?Connector $connector = null,
    ): ResponseOfLandingPageVariableResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPage/{id}/variables.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLandingPageVariableResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
