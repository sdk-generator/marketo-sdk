<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfIdResponse, UpdateLandingPageContentRequest};
use \MarketoSDK\Path\ContentIdIdPath8bc0a119;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1LandingPageContentContentIdJsonApi extends MarketoSDK
{
    public static function postById(
        ContentIdIdPath8bc0a119 $path,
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
