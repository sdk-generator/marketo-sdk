<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdResponse;
use \MarketoSDK\Path\FieldIdFieldSetIdIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormFieldSetFieldDeleteJsonApi extends MarketoSDK
{
    public static function postByIdAndFieldSetIdAndFieldId(
        FieldIdFieldSetIdIdPath $path,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/fieldSet/{fieldSetId}/field/{fieldId}/delete.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
