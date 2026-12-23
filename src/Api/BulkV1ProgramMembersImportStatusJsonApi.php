<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportProgramMemberResponse;
use \MarketoSDK\Path\BatchIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulkV1ProgramMembersImportStatusJsonApi extends MarketoSDK
{
    public static function getByBatchId(
        BatchIdPath $path,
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
