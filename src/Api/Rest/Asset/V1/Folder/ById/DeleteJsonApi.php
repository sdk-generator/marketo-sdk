<?php
declare(strict_types=1);

namespace MarketoSDK\Api\Rest\Asset\V1\Folder\ById;

use \UnexpectedValueException;
use \MarketoSDK\MarketoSDK;
use \MarketoSDK\DTOs\ResponseOfIdResponse;
use \MarketoSDK\DTOs\Rest\Asset\V1\Folder\ById\DeleteJson\Post;
use \MarketoSDK\Path\Rest\Asset\V1\Folder\ById\DeleteJson;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeleteJsonApi extends MarketoSDK
{
    public static function postById(
        DeleteJson $path,
        Post $body,
        ?Connector $connector = null,
    ): ResponseOfIdResponse {
        return self::call(
            method: Methods::POST,
            uri: '/rest/asset/v1/folder/{id}/delete.json',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            auth: [],
            responses: [200 => ResponseOfIdResponse::class],
            connector: self::connection($connector),
        ) ?? throw new UnexpectedValueException('Missing response body.');
    }
}
