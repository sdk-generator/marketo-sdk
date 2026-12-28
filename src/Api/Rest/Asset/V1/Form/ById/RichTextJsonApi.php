<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{AddRichTextRequest, ResponseOfLpFormFieldResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Form\ById\RichTextJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RichTextJsonApi extends MarketoSDK
{
    public static function postById(
        RichTextJson $path,
        AddRichTextRequest $body,
        ?Connector $connector = null,
    ): ResponseOfLpFormFieldResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/richText.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfLpFormFieldResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
