<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFileResponse;
use \MarketoSDK\Path\IdPath3fe33728;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RestAssetV1FileIdJsonApi extends MarketoSDK
{
    public static function get(
        IdPath3fe33728 $path,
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
