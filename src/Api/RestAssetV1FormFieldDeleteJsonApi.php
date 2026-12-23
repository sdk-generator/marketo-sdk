<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdResponse;
use \MarketoSDK\Path\FieldIdIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FormFieldDeleteJsonApi extends MarketoSDK
{
    public static function postByIdAndFieldId(
        FieldIdIdPath $path,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/form/{id}/field/{fieldId}/delete.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
