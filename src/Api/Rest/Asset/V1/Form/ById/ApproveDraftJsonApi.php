<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfLpFormResponse;
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\ApproveDraftJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ApproveDraftJsonApi extends MarketoSDK
{
    public static function postById(
        ApproveDraftJson $path,
        ?Connector $connector = null,
    ): ResponseOfLpFormResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/approveDraft.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfLpFormResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
