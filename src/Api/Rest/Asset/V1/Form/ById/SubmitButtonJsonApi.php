<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLpFormResponse, SubmitButtonRequest};
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\SubmitButtonJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class SubmitButtonJsonApi extends MarketoSDK
{
    public static function postById(
        SubmitButtonJson $path,
        SubmitButtonRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLpFormResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/submitButton.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpFormResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
