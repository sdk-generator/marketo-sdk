<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLandingPageVariableResponse;
use \MarketoSDK\Path\IdVariableIdPath;
use \MarketoSDK\Query\UpdateLandingPageVariableUsingPOSTQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageVariableVariableIdJsonApi extends MarketoSDK
{
    public static function postById(
        IdVariableIdPath $path,
        UpdateLandingPageVariableUsingPOSTQuery $query,
        ?Connector $connector = null,
    ): ResponseOfLandingPageVariableResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPage/{id}/variable/{variableId}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLandingPageVariableResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
