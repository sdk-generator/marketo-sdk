<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Program\Members\Export\ByExportId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfExportResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StatusJsonApi extends MarketoSDK
{
    public static function getByExportId(
        string $exportId,
        ?Connector $connector = null,
    ): ResponseOfExportResponse {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/program/members/export/{exportId}/status.json',
            path: new UriParams(['exportId' => $exportId]),
            auth: [],
            responses: [200 => ResponseOfExportResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
