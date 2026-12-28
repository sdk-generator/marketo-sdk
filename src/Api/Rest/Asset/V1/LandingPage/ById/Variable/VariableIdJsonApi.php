<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage\ById\Variable;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLandingPageVariableResponse;
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\Variable\VariableIdJson;
use \MarketoSDK\Query\Rest\Asset\V1\LandingPage\ById\Variable\VariableIdJson\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VariableIdJsonApi extends MarketoSDK
{
    public static function postById(
        VariableIdJson $path,
        Post $query,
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
