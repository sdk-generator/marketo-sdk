<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\File;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfFileResponse;
use \MarketoSDK\Query\Rest\Asset\V1\File\ByNameJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ByNameJsonApi extends MarketoSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): ResponseOfFileResponse {
        return self::call(
            method: Methods::GET,
            uri: '/rest/asset/v1/file/byName.json',
            query: $query,
            auth: [],
            responses: [200 => ResponseOfFileResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
