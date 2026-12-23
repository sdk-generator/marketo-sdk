<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfExportResponse;
use \MarketoSDK\Path\ApiNameExportIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulkV1CustomobjectsExportEnqueueJsonApi extends MarketoSDK
{
    public static function postByApiNameAndExportId(
        ApiNameExportIdPath $path,
        ?Connector $connector = null,
    ): ResponseOfExportResponse {
        return self::call(
            method: Methods::POST,
            uri: '/bulk/v1/customobjects/{apiName}/export/{exportId}/enqueue.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfExportResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
