<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Path\ApiNameBatchIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulkV1CustomobjectsImportFailuresJsonApi extends MarketoSDK
{
    public static function getByApiNameAndBatchId(
        ApiNameBatchIdPath $path,
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/customobjects/{apiName}/import/{batchId}/failures.json',
            path: $path,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
