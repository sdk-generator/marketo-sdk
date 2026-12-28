<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\V1\Customobjects\ByCustomObjectName;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\{DeleteCustomObjectRequest, ResponseOfCustomObject};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postByCustomObjectName(
        string $customObjectName,
        DeleteCustomObjectRequest|null $body = null,
        ?Connector $connector = null,
    ): ResponseOfCustomObject {
        return self::call(
            method: Methods::POST,
            uri: '/rest/v1/customobjects/{customObjectName}/delete.json',
            path: new UriParams(['customObjectName' => $customObjectName]),
            body: $body,
            contentType: 'application/json',
            auth: [],
            responses: [200 => ResponseOfCustomObject::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
