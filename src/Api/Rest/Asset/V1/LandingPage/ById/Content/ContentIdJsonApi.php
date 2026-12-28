<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage\ById\Content;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfIdResponse, UpdateLandingPageContentRequest};
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\Content\ContentIdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentIdJsonApi extends MarketoSDK
{
    public static function postById(
        ContentIdJson $path,
        UpdateLandingPageContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPage/{id}/content/{contentId}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
