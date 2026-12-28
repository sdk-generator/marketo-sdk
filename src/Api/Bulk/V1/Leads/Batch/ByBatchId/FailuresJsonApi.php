<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Leads\Batch\ByBatchId;

use \UnexpectedValueException;
use \stdClass;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Path\Bulk\V1\Leads\Batch\ByBatchId\FailuresJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FailuresJsonApi extends MarketoSDK
{
    public static function getByBatchId(
        FailuresJson $path,
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/leads/batch/{batchId}/failures.json',
            path: $path,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
