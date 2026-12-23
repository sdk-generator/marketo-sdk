<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfLpFormFieldResponse, UpdateFormFieldRequest};
use \MarketoSDK\Path\FieldIdIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormFieldFieldIdJsonApi extends MarketoSDK
{
    public static function postById(
        FieldIdIdPath $path,
        UpdateFormFieldRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLpFormFieldResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/field/{fieldId}.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpFormFieldResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
