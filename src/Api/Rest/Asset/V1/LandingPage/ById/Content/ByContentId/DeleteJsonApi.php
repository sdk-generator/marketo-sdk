<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPage\ById\Content\ByContentId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdResponse;
use \MarketoSDK\Path\Rest\Asset\V1\LandingPage\ById\Content\ByContentId\DeleteJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postByIdAndContentId(
        DeleteJson $path,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPage/{id}/content/{contentId}/delete.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
