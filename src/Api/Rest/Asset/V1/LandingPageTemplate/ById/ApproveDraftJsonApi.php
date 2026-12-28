<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\LandingPageTemplate\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLpTemplateResponse;
use \MarketoSDK\Path\Rest\Asset\V1\LandingPageTemplate\ById\ApproveDraftJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApproveDraftJsonApi extends MarketoSDK
{
    public static function postById(
        ApproveDraftJson $path,
        ?Connector $connector = null,
    ): ResponseOfLpTemplateResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/landingPageTemplate/{id}/approveDraft.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfLpTemplateResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
