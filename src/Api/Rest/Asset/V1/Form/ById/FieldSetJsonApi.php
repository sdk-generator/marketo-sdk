<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{AddFormFieldSetRequest, ResponseOfLpFormFieldResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\FieldSetJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FieldSetJsonApi extends MarketoSDK
{
    public static function postById(
        FieldSetJson $path,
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
