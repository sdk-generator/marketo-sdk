<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfExportResponse;
use \MarketoSDK\Path\ApiNameExportIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulkV1CustomobjectsExportStatusJsonApi extends MarketoSDK
{
    public static function getByApiNameAndExportId(
        ApiNameExportIdPath $path,
        ?Connector $connector = null,
    ): ResponseOfExportResponse {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/customobjects/{apiName}/export/{exportId}/status.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfExportResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
