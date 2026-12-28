<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Customobjects\ByApiName\Export\ByExportId;

use \UnexpectedValueException;
use \stdClass;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\Headers\Bulk\V1\Customobjects\ByApiName\Export\ByExportId\FileJson\Get;
use \MarketoSDK\Path\Bulk\V1\Customobjects\ByApiName\Export\ByExportId\FileJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class FileJsonApi extends MarketoSDK
{
    public static function getByApiNameAndExportId(
        FileJson $path,
        Get $headers = new Get(),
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
