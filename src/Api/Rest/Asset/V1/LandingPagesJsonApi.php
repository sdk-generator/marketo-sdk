<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateLandingPageRequest, ResponseOfLandingPageResponse};
use \MarketoSDK\Query\Rest\Asset\V1\LandingPagesJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class LandingPagesJsonApi extends MarketoSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLandingPageResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPages.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLandingPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function post(
        CreateLandingPageRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLandingPageResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPages.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLandingPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
