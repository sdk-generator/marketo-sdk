<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Customobjects\ByApiName;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfExportResponseWithToken;
use \MarketoSDK\Query\Bulk\V1\Customobjects\ByApiName\ExportJson\Get;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ExportJsonApi extends MarketoSDK
{
    public static function getByApiName(
        string $apiName,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ResponseOfExportResponseWithToken {
        return self::call(
            method: Methods::GET,
            uri: '/bulk/v1/customobjects/{apiName}/export.json',
            path: new UriParams(['apiName' => $apiName]),
            query: $query,
            auth: [],
            responses: [200 => ResponseOfExportResponseWithToken::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
