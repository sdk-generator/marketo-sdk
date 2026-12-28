<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Form\ByFormId\Field\ByFieldId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{AddFormFieldVisibilityRequest, ResponseOfFormVisibilityRuleResponse};
use \MarketoSDK\Path\Rest\Asset\V1\Form\ByFormId\Field\ByFieldId\VisibilityJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class VisibilityJsonApi extends MarketoSDK
{
    public static function postByFormIdAndFieldId(
        VisibilityJson $path,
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
