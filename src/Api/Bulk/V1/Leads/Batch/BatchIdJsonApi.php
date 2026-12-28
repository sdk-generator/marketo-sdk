<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Leads\Batch;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportLeadResponse;
use \MarketoSDK\Path\Bulk\V1\Leads\Batch\BatchIdJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BatchIdJsonApi extends MarketoSDK
{
    public static function get(
        BatchIdJson $path,
        ?Connector $connector = null,
    ): ResponseOfImportLeadResponse {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/leads/batch/{batchId}.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfImportLeadResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
