<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\File\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfFileResponse, UpdateFileContentRequest};
use \MarketoSDK\Path\Rest\Asset\V1\File\ById\ContentJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ContentJsonApi extends MarketoSDK
{
    public static function postById(
        ContentJson $path,
        UpdateFileContentRequest $body,
        ?Connector $connector = null,
    ): ResponseOfFileResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/file/{id}/content.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfFileResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
