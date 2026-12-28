<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Customobjects\ByApiName\Import\ByBatchId;

use \UnexpectedValueException;
use \stdClass;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Path\Bulk\V1\Customobjects\ByApiName\Import\ByBatchId\WarningsJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class WarningsJsonApi extends MarketoSDK
{
    public static function getByApiNameAndBatchId(
        WarningsJson $path,
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/customobjects/{apiName}/import/{batchId}/warnings.json',
            path: $path,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
