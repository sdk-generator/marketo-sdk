<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Customobjects\ByApiName\Import\ByBatchId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportCustomObjectResponse;
use \MarketoSDK\Path\Bulk\V1\Customobjects\ByApiName\Import\ByBatchId\StatusJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatusJsonApi extends MarketoSDK
{
    public static function getByApiNameAndBatchId(
        StatusJson $path,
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
