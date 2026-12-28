<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLandingPageResponse;
use \MarketoSDK\Query\Rest\Asset\V1\LandingPage\ByNameJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByNameJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfLandingPageResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPage/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLandingPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
