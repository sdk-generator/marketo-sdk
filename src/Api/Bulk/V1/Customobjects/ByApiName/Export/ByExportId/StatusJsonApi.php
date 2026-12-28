<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Customobjects\ByApiName\Export\ByExportId;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfExportResponse;
use \MarketoSDK\Path\Bulk\V1\Customobjects\ByApiName\Export\ByExportId\StatusJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class StatusJsonApi extends MarketoSDK
{
    public static function getByApiNameAndExportId(
        StatusJson $path,
        ?Connector $connector = null,
    ): ResponseOfExportResponse {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/customobjects/{apiName}/export/{exportId}/status.json',
            path: $path,
            auth: [],
            responses: [200 => ResponseOfExportResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
