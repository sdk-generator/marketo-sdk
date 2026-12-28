<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Program\Members\Export\ByExportId;

use \UnexpectedValueException;
use \stdClass;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Headers\Bulk\V1\Program\Members\Export\ByExportId\FileJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class FileJsonApi extends MarketoSDK
{
    public static function getByExportId(
        string $exportId,
        Get $headers = new Get(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/program/members/export/{exportId}/file.json',
            path: new UriParams(['exportId' => $exportId]),
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
