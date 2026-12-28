<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Leads\Export;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ExportLeadRequest, ResponseOfExportResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class CreateJsonApi extends MarketoSDK
{
    public static function post(
        ExportLeadRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfExportResponse {
        return self::call(
            method: Methods::POST,
            uri: '/bulk/v1/leads/export/create.json',
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfExportResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
