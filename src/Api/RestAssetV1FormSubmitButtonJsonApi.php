<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLpFormResponse, SubmitButtonRequest};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormSubmitButtonJsonApi extends MarketoSDK
{
    public static function postById(
        IdPathdb55e3c2 $path,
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
