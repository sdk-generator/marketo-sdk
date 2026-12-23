<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \stdClass;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Headers\RangeHeaders;
use \MarketoSDK\Path\ApiNameExportIdPath;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class BulkV1CustomobjectsExportFileJsonApi extends MarketoSDK
{
    public static function getByApiNameAndExportId(
        ApiNameExportIdPath $path,
        RangeHeaders $headers = new RangeHeaders(),
        ?Connector $connector = null,
    ): stdClass {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/customobjects/{apiName}/export/{exportId}/file.json',
            path: $path,
            headers: $headers,
            auth: [],
            responses: [200 => stdClass::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
