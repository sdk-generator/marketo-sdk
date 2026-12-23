<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportLeadResponse;
use \MarketoSDK\Path\BatchIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulkV1LeadsBatchBatchIdJsonApi extends MarketoSDK
{
    public static function get(
        BatchIdPath $path,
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
