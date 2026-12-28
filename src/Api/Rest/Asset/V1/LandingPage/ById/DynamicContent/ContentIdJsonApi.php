<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage\ById\DynamicContent;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{
    ResponseOfIdResponse, ResponseOfLandingPageDynamicContentResponse, UpdateLandingPageDynamicContentRequest
};
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\DynamicContent\ContentIdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentIdJsonApi extends MarketoSDK
{
    public static function getById(
        ContentIdJson $path,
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
        ContentIdJson $path,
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
