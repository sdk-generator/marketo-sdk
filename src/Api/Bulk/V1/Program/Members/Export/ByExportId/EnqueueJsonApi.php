<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Program\Members\Export\ByExportId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfExportResponse;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class EnqueueJsonApi extends MarketoSDK
{
    public static function postByExportId(
        string $exportId,
        ?Connector $connector = null,
    ): ResponseOfExportResponse {
        return self::call(
            method: Methods::POST,
            uri: '/bulk/v1/program/members/export/{exportId}/enqueue.json',
            path: new UriParams(['exportId' => $exportId]),
            auth: [],
            responses: [200 => ResponseOfExportResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
