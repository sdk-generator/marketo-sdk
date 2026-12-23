<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{
    ResponseOfIdResponse, ResponseOfLandingPageDynamicContentResponse, UpdateLandingPageDynamicContentRequest
};
use \MarketoSDK\Path\{ContentIdIdPath1d1e9c89, ContentIdIdPath3b658671};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageDynamicContentContentIdJsonApi extends MarketoSDK
{
    public static function getById(
        ContentIdIdPath1d1e9c89 $path,
        ?Connector $connector = null,
    ): ResponseOfLandingPageDynamicContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPage/{id}/dynamicContent/{contentId}.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfLandingPageDynamicContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        ContentIdIdPath3b658671 $path,
        UpdateLandingPageDynamicContentRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPage/{id}/dynamicContent/{contentId}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
