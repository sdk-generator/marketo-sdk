<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPageTemplate\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfIdResponse, ResponseOfLpTemplateGetContentResponse};
use \MarketoSDK\DTOs\Rest\Asset\V1\LandingPageTemplate\ById\ContentJson\Post;
use \MarketoSDK\Path\Rest\Asset\V1\LandingPageTemplate\ById\ContentJson;
use \MarketoSDK\Query\Rest\Asset\V1\LandingPageTemplate\ById\ContentJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentJsonApi extends MarketoSDK
{
    public static function getById(
        ContentJson $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfLpTemplateGetContentResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/landingPageTemplate/{id}/content.json',
            path: $path,
            query: $query,
            auth: [],
            responses: [200 => ResponseOfLpTemplateGetContentResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }

    public static function postById(
        ContentJson $path,
        Post $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPageTemplate/{id}/content.json',
            path: $path,
            body: $body,
            contentType: 'multipart/form-data',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
