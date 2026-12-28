<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLandingPageResponse, UpdateLandingPageRequest};
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\IdJson;
use \MarketoSDK\Query\Rest\Asset\V1\LandingPage\IdJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        IdJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLandingPageResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPage/{id}.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLandingPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        IdJson $path,
        UpdateLandingPageRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLandingPageResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPage/{id}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLandingPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
