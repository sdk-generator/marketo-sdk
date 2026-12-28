<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Customobjects\ByApiName;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfImportCustomObjectResponse;
use \MarketoSDK\DTOs\Bulk\V1\Customobjects\ByApiName\ImportJson\Post as ImportJsonPost;
use \MarketoSDK\Query\Bulk\V1\Customobjects\ByApiName\ImportJson\Post;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ImportJsonApi extends MarketoSDK
{
    public static function postByApiName(
        string $apiName,
        Post $query,
        ImportJsonPost $body,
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
