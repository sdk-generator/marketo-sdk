<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\File;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFileResponse;
use \MarketoSDK\Path\Rest\Asset\V1\File\IdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class IdJsonApi extends MarketoSDK
{
    public static function get(
        IdJson $path,
        ?Connector $connector = null,
    ): ResponseOfFileResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/file/{id}.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfFileResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
