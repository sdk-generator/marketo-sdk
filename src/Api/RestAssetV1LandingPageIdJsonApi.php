<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLandingPageResponse, UpdateLandingPageRequest};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \MarketoSDK\Query\GetLandingPageByIdUsingGETQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageIdJsonApi extends MarketoSDK
{
    public static function get(
        IdPathdb55e3c2 $path,
        ?GetLandingPageByIdUsingGETQuery $query = null,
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
        IdPathdb55e3c2 $path,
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
