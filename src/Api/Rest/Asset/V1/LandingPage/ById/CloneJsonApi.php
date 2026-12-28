<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{CloneLandingPageRequest, ResponseOfLandingPageResponse};
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\CloneJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CloneJsonApi extends MarketoSDK
{
    public static function postById(
        CloneJson $path,
        CloneLandingPageRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLandingPageResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPage/{id}/clone.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLandingPageResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
