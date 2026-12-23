<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportCustomObjectResponse;
use \MarketoSDK\Path\ApiNameBatchIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulkV1CustomobjectsImportStatusJsonApi extends MarketoSDK
{
    public static function getByApiNameAndBatchId(
        ApiNameBatchIdPath $path,
        ?Connector $connector = null,
    ): ResponseOfImportCustomObjectResponse {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/customobjects/{apiName}/import/{batchId}/status.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfImportCustomObjectResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
