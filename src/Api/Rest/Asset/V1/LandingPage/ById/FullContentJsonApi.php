<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfGetLandingPageFullContentResponse;
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\FullContentJson;
use \MarketoSDK\Query\Rest\Asset\V1\LandingPage\ById\FullContentJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FullContentJsonApi extends MarketoSDK
{
    public static function getById(
        FullContentJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfGetLandingPageFullContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPage/{id}/fullContent.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfGetLandingPageFullContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
