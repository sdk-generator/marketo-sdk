<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLandingPageVariableResponse;
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\VariablesJson;
use \MarketoSDK\Query\Rest\Asset\V1\LandingPage\ById\VariablesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VariablesJsonApi extends MarketoSDK
{
    public static function getById(
        VariablesJson $path,
        ?Get $query = null,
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
