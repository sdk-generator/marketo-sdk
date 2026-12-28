<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CreateLandingPageContentRequest, ResponseOfIdResponse, ResponseOfLandingPageContentResponse};
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\ContentJson;
use \MarketoSDK\Query\Rest\Asset\V1\LandingPage\ById\ContentJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentJsonApi extends MarketoSDK
{
    public static function getById(
        ContentJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLandingPageContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPage/{id}/content.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLandingPageContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        ContentJson $path,
        CreateLandingPageContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPage/{id}/content.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
