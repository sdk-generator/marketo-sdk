<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Program\Members\Import\ByBatchId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportProgramMemberResponse;
use \MarketoSDK\Path\Bulk\V1\Program\Members\Import\ByBatchId\StatusJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatusJsonApi extends MarketoSDK
{
    public static function getByBatchId(
        StatusJson $path,
        ?Connector $connector = null,
    ): ResponseOfImportProgramMemberResponse {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/program/members/import/{batchId}/status.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfImportProgramMemberResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
