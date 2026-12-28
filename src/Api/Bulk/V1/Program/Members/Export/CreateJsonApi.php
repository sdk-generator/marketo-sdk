<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Program\Members\Export;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ExportProgramMemberRequest, ResponseOfExportResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CreateJsonApi extends MarketoSDK
{
    public static function post(
        ExportProgramMemberRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfExportResponse {
        return self::call(
            method: Methods::POST,
            uri: '/bulk/v1/program/members/export/create.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfExportResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
