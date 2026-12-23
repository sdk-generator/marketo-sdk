<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{AddFormFieldVisibilityRequest, ResponseOfFormVisibilityRuleResponse};
use \MarketoSDK\Path\FieldIdFormIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormFieldVisibilityJsonApi extends MarketoSDK
{
    public static function postByFormIdAndFieldId(
        FieldIdFormIdPath $path,
        AddFormFieldVisibilityRequest $body,
        ?Connector $connector = null,
    ): ResponseOfFormVisibilityRuleResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{formId}/field/{fieldId}/visibility.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfFormVisibilityRuleResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
