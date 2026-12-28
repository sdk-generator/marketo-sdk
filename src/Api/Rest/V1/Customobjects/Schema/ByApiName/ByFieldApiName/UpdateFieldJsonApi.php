<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Customobjects\Schema\ByApiName\ByFieldApiName;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{ResponseOfCustomObjectType, UpdateCustomObjectTypeFieldRequest};
use \MarketoSDK\Path\Rest\V1\Customobjects\Schema\ByApiName\ByFieldApiName\UpdateFieldJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class UpdateFieldJsonApi extends MarketoSDK
{
    public static function postByApiNameAndFieldApiName(
        UpdateFieldJson $path,
        UpdateCustomObjectTypeFieldRequest $body,
        ?Connector $connector = null,
    ): ResponseOfCustomObjectType {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/customobjects/schema/{apiName}/{fieldApiName}/updateField.json',
            path: $path,
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObjectType::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
