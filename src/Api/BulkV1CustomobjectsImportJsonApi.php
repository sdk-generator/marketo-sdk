<?php
declare(strict_types=1);

namespace MarketoSDK\Api;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportCustomObjectResponse;
use \MarketoSDK\DTOs\Bulk\V1\Customobjects\ByApiName\ImportJson\Post;
use \MarketoSDK\Query\ImportCustomObjectUsingPOSTQuery;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class BulkV1CustomobjectsImportJsonApi extends MarketoSDK
{
    public static function postByApiName(
        string $apiName,
        ImportCustomObjectUsingPOSTQuery $query,
        Post $body,
        ?Connector $connector = null,
    ): ResponseOfImportCustomObjectResponse {
        return self::call(
            method: Methods::POST,
            uri: '/bulk/v1/customobjects/{apiName}/import.json',
            path: new UriParams(['apiName' => $apiName]),
            query: $query,
            body: $body,
            contentType: 'multipart/form-data',
            auth: [],
            responses: [200 => ResponseOfImportCustomObjectResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
