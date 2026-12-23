<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{AddFormFieldSetRequest, ResponseOfLpFormFieldResponse};
use \MarketoSDK\Path\IdPathdb55e3c2;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormFieldSetJsonApi extends MarketoSDK
{
    public static function postById(
        IdPathdb55e3c2 $path,
        AddFormFieldSetRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLpFormFieldResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/fieldSet.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpFormFieldResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
