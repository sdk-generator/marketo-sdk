<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Bulk\V1\Customobjects\ByApiName\Export;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ExportCustomObjectRequest, ResponseOfExportResponse};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class CreateJsonApi extends MarketoSDK
{
    public static function postByApiName(
        string $apiName,
        ExportCustomObjectRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfExportResponse {
        return self::call(
            method: Methods::POST,
            uri: '/bulk/v1/customobjects/{apiName}/export/create.json',
            path: new UriParams(['apiName' => $apiName]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfExportResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
