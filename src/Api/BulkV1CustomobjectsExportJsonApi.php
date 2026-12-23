<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfExportResponseWithToken;
use \MarketoSDK\Query\BatchSizeNextPageTokenStatusQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BulkV1CustomobjectsExportJsonApi extends MarketoSDK
{
    public static function getByApiName(
        string $apiName,
        ?BatchSizeNextPageTokenStatusQuery $query = null,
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
