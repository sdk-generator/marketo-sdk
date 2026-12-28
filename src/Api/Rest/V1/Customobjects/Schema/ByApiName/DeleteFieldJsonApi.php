<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Customobjects\Schema\ByApiName;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteCustomObjectTypeFieldsRequest, ResponseOfCustomObjectType};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DeleteFieldJsonApi extends MarketoSDK
{
    public static function postByApiName(
        string $apiName,
        DeleteCustomObjectTypeFieldsRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCustomObjectType {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/customobjects/schema/{apiName}/deleteField.json',
            path: new UriParams(['apiName' => $apiName]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObjectType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
